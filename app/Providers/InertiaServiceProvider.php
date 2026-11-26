<?php

declare(strict_types=1);

namespace App\Providers;

use App\Extensions\Inertia\Composers\CamelCasePageComposer;
use App\Extensions\Inertia\Middleware\ConvertPageToCamelCaseMiddleware;
use App\Extensions\Inertia\Middleware\ConvertRequestKeysToSnakeCaseMiddleware;
use Illuminate\Contracts\Http\Kernel as HttpKernelContract;
use Illuminate\Foundation\Http\Kernel as HttpKernel;
use Illuminate\Support\ServiceProvider;

final class InertiaServiceProvider extends ServiceProvider
{
    private function configureCamelCase(): void
    {
        if (! config()->boolean('inertia.camel_case')) {
            return;
        }

        /*
         * Into the kernel and not the router: the kernel writes its groups over the router's
         * when it is created, which in a test happens after the providers boot. Through its
         * contract, which is what the container shares: asking for the class would build a second kernel.
         */
        $this->callAfterResolving(HttpKernelContract::class, function (HttpKernel $kernel): void {
            $camelCaseMiddleware = [
                ConvertRequestKeysToSnakeCaseMiddleware::class,
                ConvertPageToCamelCaseMiddleware::class,
            ];

            foreach ($camelCaseMiddleware as $middleware) {
                $kernel->appendMiddlewareToGroup('web', $middleware);
            }
        });

        view()->composer('app', CamelCasePageComposer::class);
    }

    public function boot(): void
    {
        $this->configureCamelCase();
    }
}
