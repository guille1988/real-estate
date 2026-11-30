<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Enums\AssetEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Inertia\Middleware;
use Throwable;

final class HandleInertiaRequestMiddleware extends Middleware
{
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
