<?php

declare(strict_types=1);

namespace App\Extensions\Inertia\Middleware;

use App\Extensions\Inertia\Converters\RequestConverter;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final readonly class ConvertRequestKeysToSnakeCaseMiddleware
{
    public function __construct(private RequestConverter $requestConverter) {}

    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        /*
         * The application's controllers read snake_case. The controllers of
         * the packages are left alone: their payloads must arrive exactly as sent.
         */
        $controller = $request->route()?->getControllerClass();

        $readsSnakeCase = str($controller)->startsWith('App\\');

        if ($readsSnakeCase) {
            $this->requestConverter->toSnakeCase($request);
        }

        return $next($request);
    }
}
