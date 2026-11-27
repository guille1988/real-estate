<?php

declare(strict_types=1);

use App\Support\AssetHelper;
use Illuminate\Support\Facades\Storage;

it('answers the url of each asset in the default format of the images.', function (string|array $asset, array $names): void {
    Storage::fake('assets');

    $format = config()->string('images.default_format');

    $urls = collect($names)
        ->mapWithKeys(fn (string $name): array => [$name => Storage::disk('assets')->url("$name.$format")])
        ->toArray();

    expect(app(AssetHelper::class)($asset))
        ->toBe($urls);
})->with([
    'one asset' => ['hero', ['hero']],
    'several assets' => [['hero', 'logo'], ['hero', 'logo']],
]);
