<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Symfony\Component\Finder\SplFileInfo;

arch('every custom exception is final, ends in Exception and extends Exception')
    ->expect('App\Exceptions')
    ->classes()
    ->toBeFinal()
    ->toHaveSuffix('Exception')
    ->toExtend(Exception::class);

it('sets the message and code of every custom exception in its own constructor, not in its properties', function (): void {
    $exceptions = collect(File::files(base_path('app/Exceptions')))->map(
        /** @return class-string<Exception> */
        function (SplFileInfo $file): string {
            $exception = str($file->getFilenameWithoutExtension())
                ->prepend('App\\Exceptions\\')
                ->toString();

            throw_unless(is_subclass_of($exception, Exception::class), "[$exception] is not an exception.");

            return $exception;
        },
    );

    $settingThemElsewhere = $exceptions->reject(function (string $exception): bool {
        $reflection = new ReflectionClass($exception);

        $constructor = $reflection->getConstructor();
        $message = $reflection->getProperty('message');
        $code = $reflection->getProperty('code');

        return $constructor?->getDeclaringClass()->name === $exception
            && $constructor->getNumberOfParameters() === 0
            && $message->getDeclaringClass()->name === Exception::class
            && $code->getDeclaringClass()->name === Exception::class;
    });

    expect($settingThemElsewhere->all())->toBeEmpty();
});
