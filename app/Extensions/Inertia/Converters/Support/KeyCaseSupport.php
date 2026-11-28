<?php

declare(strict_types=1);

namespace App\Extensions\Inertia\Converters\Support;

use Closure;
use Illuminate\Support\Stringable;
use stdClass;

final readonly class KeyCaseSupport
{
    /**
     * Every key, at every level of arrays and objects; the values keep their text.
     *
     * @param  array<array-key, mixed>  $content
     * @return ($content is array<string, mixed> ? array<string, mixed> : array<array-key, mixed>)
     */
    public function toCamelKeys(array $content): array
    {
        return $this->convertKeys($content, 'camel');
    }

    /**
     * @param  array<array-key, mixed>  $content
     * @return ($content is array<string, mixed> ? array<string, mixed> : array<array-key, mixed>)
     */
    public function toSnakeKeys(array $content): array
    {
        return $this->convertKeys($content, 'snake');
    }

    // A prop name can be a path (`user_rows.items`), so each of its segments is converted.
    public function toCamelPath(string $path): string
    {
        return $this->convertPath($path, 'camel');
    }

    public function toSnakePath(string $path): string
    {
        return $this->convertPath($path, 'snake');
    }

    /**
     * An object stays an object, so the validation errors still reach the frontend as `{}` when there are none.
     *
     * @param  array<array-key, mixed>  $content
     * @param  'camel'|'snake'  $case
     * @return ($content is array<string, mixed> ? array<string, mixed> : array<array-key, mixed>)
     */
    private function convertKeys(array $content, string $case): array
    {
        return collect($content)
            ->mapWithKeys(function (mixed $value, int|string $key) use ($case): array {
                $convertedKey = is_string($key)
                    ? $this->convertPath($key, $case)
                    : $key;

                $convertedValue = match (true) {
                    $value instanceof stdClass => (object) $this->convertKeys(get_object_vars($value), $case),
                    is_array($value) => $this->convertKeys($value, $case),
                    default => $value,
                };

                return [$convertedKey => $convertedValue];
            })->toArray();
    }

    /**
     * @param  'camel'|'snake'  $case
     */
    private function convertPath(string $path, string $case): string
    {
        return str($path)
            ->explode('.')
            ->map(fn (string $segment): string => $this->transformation($case)(str($segment))->toString())
            ->implode('.');
    }

    /**
     * @param  'camel'|'snake'  $case
     * @return Closure(Stringable): Stringable
     */
    private function transformation(string $case): Closure
    {
        return match ($case) {
            'camel' => fn (Stringable $key): Stringable => $key->camel(),
            'snake' => fn (Stringable $key): Stringable => $key->snake(),
        };
    }
}
