<?php

declare(strict_types=1);

use App\Extensions\Inertia\Middleware\ConvertPageToCamelCaseMiddleware;
use App\Extensions\Inertia\Middleware\ConvertRequestKeysToSnakeCaseMiddleware;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Contracts\Http\Kernel as HttpKernelContract;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Http\Kernel as HttpKernel;
use Illuminate\View\Factory;

it('converts the requests and the pages of the web group while camelCase is on.', function (): void {
    $kernel = app(HttpKernelContract::class);

    throw_unless($kernel instanceof HttpKernel, 'The HTTP kernel is not the one of the framework.');

    $webMiddleware = data_get($kernel->getMiddlewareGroups(), 'web');
    $composesTheRootView = app(Factory::class)
        ->getDispatcher()
        ->hasListeners('composing: app');

    expect(config('inertia.camel_case'))->toBeTrue()
        ->and($webMiddleware)->toContain(ConvertRequestKeysToSnakeCaseMiddleware::class, ConvertPageToCamelCaseMiddleware::class)
        ->and($composesTheRootView)->toBeTrue();
});

it('leaves the requests and the pages as the backend writes them while camelCase is off.', function (): void {
    $application = require base_path('bootstrap/app.php');

    throw_unless($application instanceof Application, 'The application could not be created.');

    $application->booting(function () use ($application): void {
        $application->make('config')->set('inertia.camel_case', false);
    });
    $application->make(Kernel::class)->bootstrap();

    $kernel = $application->make(HttpKernelContract::class);

    throw_unless($kernel instanceof HttpKernel, 'The HTTP kernel is not the one of the framework.');

    $webMiddleware = data_get($kernel->getMiddlewareGroups(), 'web');
    $composesTheRootView = $application->make(Factory::class)
        ->getDispatcher()
        ->hasListeners('composing: app');

    expect($webMiddleware)->not->toContain(ConvertRequestKeysToSnakeCaseMiddleware::class)
        ->and($webMiddleware)->not->toContain(ConvertPageToCamelCaseMiddleware::class)
        ->and($composesTheRootView)->toBeFalse();
});
