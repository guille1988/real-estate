<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Actions\GetAppearance;
use App\Actions\GetLocale;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Number;
use Symfony\Component\HttpFoundation\Response;

final readonly class HandlePreferencesMiddleware
{
    public function __construct(
        private GetLocale $getLocale,
        private GetAppearance $getAppearance,
    ) {}

    /**
     * Numbers follow the language too: the validator writes the position of an item of a list with them
     * (":ordinal-position"). The prices are the exception: they are dollars, written the American way.
     * The appearance reaches the root view as well, which paints the first page in it before any script.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $this->getLocale->execute($request);
        $appearance = $this->getAppearance->execute($request);

        app()->setLocale($locale->value);
        view()->share('appearance', $appearance);
        inertia()->share([
            'locale' => $locale->toFrontend(),
            'appearance' => $appearance->toFrontend(),
        ]);

        /** @var Response */
        return Number::withLocale($locale->value, fn (): Response => $next($request));
    }
}
