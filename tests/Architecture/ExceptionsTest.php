<?php

declare(strict_types=1);

/**
 * Every custom exception of the application, by its short name.
 *
 * @return array<string, array{string}>
 */
function everyException(): array
{
    return collect(glob(dirname(__DIR__, 2).'/app/Exceptions/*.php') ?: [])
        ->mapWithKeys(fn (string $path): array => [basename($path, '.php') => ['App\\Exceptions\\'.basename($path, '.php')]])
        ->toArray();
}

arch('every custom exception is final, ends in Exception and extends Exception.')
    ->expect('App\Exceptions')
    ->classes()
    ->toBeFinal()
    ->toHaveSuffix('Exception')
    ->toExtend(Exception::class);

it('sets the message and code of each custom exception in its own constructor, not in its properties.', function (string $exception): void {
    throw_unless(is_subclass_of($exception, Exception::class), "[$exception] is not an exception.");

    $reflection = new ReflectionClass($exception);

    expect($reflection->getConstructor()?->getDeclaringClass()->getName())
        ->toBe($exception)
        ->and($reflection->getConstructor()?->getNumberOfParameters())
        ->toBe(0)
        ->and($reflection->getProperty('message')->getDeclaringClass()->getName())
        ->toBe(Exception::class)
        ->and($reflection->getProperty('code')->getDeclaringClass()->getName())
        ->toBe(Exception::class);
})->with(everyException());
