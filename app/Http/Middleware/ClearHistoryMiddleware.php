<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

final class ClearHistoryMiddleware
{
    public function handle(Request $request, Closure $next): mixed
    {
        inertia()->clearHistory();

        return $next($request);
    }
}
