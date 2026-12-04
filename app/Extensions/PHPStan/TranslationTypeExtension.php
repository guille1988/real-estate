<?php

declare(strict_types=1);

namespace App\Extensions\PHPStan;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\InterpolatedStringPart;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar\InterpolatedString;
use PHPStan\Analyser\Scope;
use PHPStan\Type\Accessory\AccessoryNonEmptyStringType;
use PHPStan\Type\ArrayType;
use PHPStan\Type\ExpressionTypeResolverExtension;
use PHPStan\Type\IntersectionType;
use PHPStan\Type\MixedType;
use PHPStan\Type\StringType;
use PHPStan\Type\Type;
use SplFileInfo;

/*
 * Larastan types `__()` and `trans()` as `array|string|null`, because a key may name a whole group of
 * texts. This extension reads the key in the English texts of lang/, which every language repeats,
 * and answers `string` when it names a text and `array` when it names a group. A key built with a
 * variable ("errors.$status.title") is a text when every key it can become names one.
 */
final class TranslationTypeExtension implements ExpressionTypeResolverExtension
{
    /** @var list<string> */
    private array $functions = ['__', 'trans'];

    /** @var array<string, mixed>|null */
    private ?array $texts = null;

    public function getType(Expr $expression, Scope $scope): ?Type
    {
        $isTranslation = $expression instanceof FuncCall
            && $expression->name instanceof Name
            && in_array($expression->name->toLowerString(), $this->functions, true);

        if (! $isTranslation) {
            return null;
        }

        $argument = collect($expression->getArgs())->first()?->value;

        if (is_null($argument)) {
            return null;
        }

        $pattern = $this->getKeyPattern($argument, $scope);

        if (is_null($pattern)) {
            return null;
        }

        // A variable stands for one part of the key: it never covers a dot.
        $regex = str($pattern)
            ->explode('*')
            ->map(fn (string $part): string => preg_quote($part, '/'))
            ->implode('[^.]+');

        $values = collect($this->getTexts())
            ->filter(fn (mixed $value, string $text): bool => str($text)->test("/^$regex(\\..+)?$/"));

        $namesTexts = $values->every(fn (mixed $value, string $text): bool => str($text)->test("/^$regex$/"));

        // The translation tests leave no text empty.
        return match (true) {
            $values->isEmpty() => null,
            $namesTexts => new IntersectionType([new StringType, new AccessoryNonEmptyStringType]),
            str($pattern)->contains('*') => null,
            default => new ArrayType(new MixedType, new MixedType),
        };
    }

    // The key as it is written, with a `*` for each part a variable gives.
    private function getKeyPattern(Expr $key, Scope $scope): ?string
    {
        if ($key instanceof InterpolatedString) {
            return collect($key->parts)
                ->map(function (Expr|InterpolatedStringPart $part): string {
                    return $part instanceof InterpolatedStringPart
                        ? $part->value
                        : '*';
                })
                ->implode('');
        }

        $constants = collect($scope->getType($key)->getConstantStrings());

        return $constants->count() === 1
            ? $constants->first()?->getValue()
            : null;
    }

    /**
     * Every English text, under its full key (`heads.about`).
     *
     * @return array<string, mixed>
     */
    private function getTexts(): array
    {
        if (is_null($this->texts)) {
            $groups = collect(File::files(lang_path('en')))
                ->mapWithKeys(function (SplFileInfo $file): array {
                    return [$file->getBasename('.php') => File::getRequire($file->getPathname())];
                })
                ->all();

            /** @var array<string, mixed> $texts */
            $texts = Arr::dot($groups);

            $this->texts = $texts;
        }

        return $this->texts;
    }
}
