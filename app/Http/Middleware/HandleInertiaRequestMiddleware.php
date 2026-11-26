<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Support\AssetHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Inertia\Middleware;
use Throwable;

final class HandleInertiaRequestMiddleware extends Middleware
{
    /**
     * The root template loaded on the first page visited.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     *
     * @throws Throwable
     */
    public function share(Request $request): array
    {
        /** @var array<string, mixed> $sharedProperties */
        $sharedProperties = parent::share($request);

        $globalAssets = cache()
            ->rememberWithTtl('global-assets', function (): array {

                /**
                 * @var array<string, string> $assets
                 */
                $assets = app()->call(AssetHelper::class, [
                    'asset' => 'real_estate_logo',
                ]);

                return $assets;
            });

        return [
            ...$sharedProperties,
            'global_assets' => fn (): array => $globalAssets,
            'auth' => [
                'user' => fn (): ?JsonResource => $request->user()?->toResource(),
            ],
        ];
    }
}
