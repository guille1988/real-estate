<?php

declare(strict_types=1);

namespace App\Extensions\PHPStan;

use PhpParser\Node;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Name;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\ShouldNotHappenException;

/**
 * Laravel's version of a native function is used instead of it, because a test can fake it:
 * its helper when it has one, its facade or class when it does not. Array functions are left
 * to the convention of collections and arrays.
 *
 * @implements Rule<FuncCall>
 */
final class NoNativeFunctionRule implements Rule
{
    /** @var array<string, string> */
    private array $replacements = [
        'base64_decode' => 'str($value)->fromBase64()',
        'base64_encode' => 'str($value)->toBase64()',
        'basename' => 'str($value)->basename()',
        'copy' => 'File::copy()',
        'curl_exec' => 'Http',
        'curl_init' => 'Http',
        'date' => 'now()->format()',
        'dirname' => 'str($value)->dirname()',
        'error_log' => 'logger()',
        'exec' => 'Process::run()',
        'explode' => 'str($value)->explode()',
        'file_exists' => 'File::exists()',
        'file_get_contents' => 'File::get()',
        'file_put_contents' => 'File::put()',
        'filemtime' => 'File::lastModified()',
        'filesize' => 'File::size()',
        'getenv' => 'env()',
        'getimagesize' => 'dimensions() of an HTTP File',
        'glob' => 'File::glob()',
        'htmlentities' => 'e()',
        'htmlspecialchars' => 'e()',
        'is_dir' => 'File::isDirectory()',
        'is_file' => 'File::isFile()',
        'is_readable' => 'File::isReadable()',
        'is_writable' => 'File::isWritable()',
        'json_decode' => 'collect()->fromJson()',
        'json_encode' => 'Js::encode()',
        'lcfirst' => 'str($value)->lcfirst()',
        'ltrim' => 'str($value)->ltrim()',
        'mb_strlen' => 'str($value)->length()',
        'mb_strtolower' => 'str($value)->lower()',
        'mb_strtoupper' => 'str($value)->upper()',
        'mb_substr' => 'str($value)->substr()',
        'mime_content_type' => 'File::mimeType()',
        'mkdir' => 'File::makeDirectory()',
        'mktime' => 'now()->setDateTime()',
        'mt_rand' => 'fake()->numberBetween()',
        'number_format' => 'Number::format()',
        'passthru' => 'Process::run()',
        'password_hash' => 'bcrypt()',
        'password_verify' => 'Hash::check()',
        'popen' => 'Process::start()',
        'preg_match' => 'str($value)->test()',
        'preg_match_all' => 'str($value)->matchAll()',
        'preg_replace' => 'str($value)->replaceMatches()',
        'preg_split' => 'str($value)->split()',
        'print_r' => 'dump()',
        'proc_open' => 'Process::start()',
        'rand' => 'fake()->numberBetween()',
        'random_bytes' => 'str()->random()',
        'random_int' => 'fake()->numberBetween()',
        'rename' => 'File::move()',
        'rmdir' => 'File::deleteDirectory()',
        'rtrim' => 'str($value)->rtrim()',
        'scandir' => 'File::files()',
        'shell_exec' => 'Process::run()',
        'sleep' => 'Sleep::for()',
        'str_contains' => 'str($value)->contains()',
        'str_ends_with' => 'str($value)->endsWith()',
        'str_ireplace' => 'str($value)->replace()',
        'str_pad' => 'str($value)->padLeft()',
        'str_repeat' => 'str($value)->repeat()',
        'str_replace' => 'str($value)->replace()',
        'str_split' => 'str($value)->split()',
        'str_starts_with' => 'str($value)->startsWith()',
        'str_word_count' => 'str($value)->wordCount()',
        'strip_tags' => 'str($value)->stripTags()',
        'strlen' => 'str($value)->length()',
        'strrev' => 'str($value)->reverse()',
        'strtolower' => 'str($value)->lower()',
        'strtotime' => 'Date::parse()',
        'strtoupper' => 'str($value)->upper()',
        'substr' => 'str($value)->substr()',
        'system' => 'Process::run()',
        'time' => 'now()',
        'trim' => 'str($value)->trim()',
        'ucfirst' => 'str($value)->ucfirst()',
        'ucwords' => 'str($value)->ucwords()',
        'uniqid' => 'str()->uuid()',
        'unlink' => 'File::delete()',
        'usleep' => 'Sleep::usleep()',
        'var_dump' => 'dump()',
        'wordwrap' => 'str($value)->wordWrap()',
    ];

    /** @var list<string> */
    private array $formattingFunctions = ['printf', 'sprintf', 'vsprintf'];

    public function getNodeType(): string
    {
        return FuncCall::class;
    }

    /**
     * @return list<IdentifierRuleError>
     *
     * @throws ShouldNotHappenException
     */
    public function processNode(Node $node, Scope $scope): array
    {
        if (! $node->name instanceof Name) {
            return [];
        }

        $function = $node->name->toLowerString();

        if (in_array($function, $this->formattingFunctions, true)) {
            return [
                RuleErrorBuilder::message("A string is built by interpolation, never with $function().")
                    ->identifier('realEstate.stringFormatting')
                    ->build(),
            ];
        }

        $replacement = data_get($this->replacements, $function);

        if (! is_string($replacement)) {
            return [];
        }

        return [
            RuleErrorBuilder::message("Laravel's version is used, because it can be faked: $replacement, never $function().")
                ->identifier('realEstate.nativeFunction')
                ->build(),
        ];
    }
}
