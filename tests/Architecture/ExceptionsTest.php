<?php

declare(strict_types=1);

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Symfony\Component\Finder\SplFileInfo;

/**
 * Every custom exception of the application.
 *
 * @return Collection<int, class-string<Exception>>
 */
function everyException(): Collection
{
    $exceptions = collect(File::files(base_path('app/Exceptions')))
        ->map(
            /** @return class-string<Exception> */
            function (SplFileInfo $file): string {
                $exception = str($file->getFilenameWithoutExtension())->prepend('App\\Exceptions\\')->toString();

                throw_unless(is_subclass_of($exception, Exception::class), "[$exception] is not an exception.");

                return $exception;
            },
        );

    throw_if($exceptions->isEmpty(), 'No custom exception was found.');

    return $exceptions;
}

arch('every custom exception is final, ends in Exception and extends Exception.')
    ->expect('App\Exceptions')
    ->classes()
    ->toBeFinal()
    ->toHaveSuffix('Exception')
    ->toExtend(Exception::class);

it('sets the message and code of every custom exception in its own constructor, not in its properties.', function (): void {
    $settingThemElsewhere = everyException()->reject(function (string $exception): bool {
        $reflection = new ReflectionClass($exception);

        return $reflection->getConstructor()?->getDeclaringClass()->getName() === $exception
            && $reflection->getConstructor()->getNumberOfParameters() === 0
            && $reflection->getProperty('message')->getDeclaringClass()->getName() === Exception::class
            && $reflection->getProperty('code')->getDeclaringClass()->getName() === Exception::class;
    });

    expect($settingThemElsewhere->all())->toBeEmpty();
});
