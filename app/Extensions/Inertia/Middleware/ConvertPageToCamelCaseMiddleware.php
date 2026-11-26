<?php

declare(strict_types=1);

namespace App\Extensions\Inertia\Middleware;

use App\Extensions\Inertia\Converters\PageConverter;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Support\Header;
use Symfony\Component\HttpFoundation\Response;

// A visit gets its page as JSON; the first one gets it in the HTML, through CamelCasePageComposer.
final readonly class ConvertPageToCamelCaseMiddleware
{
    public function __construct(private PageConverter $pageConverter) {}

    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->hasHeader(Header::INERTIA) || ! $response instanceof JsonResponse) {
            return $response;
        }

        $page = $response->getOriginalContent();

        return is_array($page)
            ? $response->setData($this->pageConverter->toCamelCase($page))
            : $response;
    }
}
