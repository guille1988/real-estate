<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Enums\AssetEnum;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Inertia\Middleware;
use Inertia\Support\Header;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

final class HandleInertiaRequestMiddleware extends Middleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = parent::handle($request, $next);

        /*
         * Horizon is not an Inertia page: Inertia would show it inside a modal over the page that sent
         * there, as the login does once the person signs in, so the browser is told to visit it whole.
         */
        $goesToHorizon = $request->hasHeader(Header::INERTIA)
            && $response instanceof RedirectResponse
            && str($response->getTargetUrl())->startsWith(route('horizon.index'));

        return $goesToHorizon
            ? inertia()->location($response->getTargetUrl())
            : $response;
    }

    /**
     * @return array<string, mixed>
     *
     * @throws Throwable
     */
    public function share(Request $request): array
    {
        /** @var array<string, mixed> $sharedProperties */
        $sharedProperties = parent::share($request);

        $globalAssets = cache()
            ->rememberWithTtl('global-assets', fn (): array => AssetEnum::getUrls(AssetEnum::Logo));

        return [
            ...$sharedProperties,
            'global_assets' => fn (): array => $globalAssets,
            'captcha_site_key' => fn (): string => config()->string('services.turnstile.site_key'),
            'auth' => [
                'user' => fn (): ?JsonResource => $request->user()?->toResource(),
            ],
        ];
    }
}
