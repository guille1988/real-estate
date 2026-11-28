<?php

declare(strict_types=1);

use App\Support\AssetHelper;
use Illuminate\Support\Facades\Storage;

it('answers the url of one asset in the default format of the images.', function (): void {
    Storage::fake('assets');

    $format = config()->string('images.default_format');

    expect(app(AssetHelper::class)('hero'))
        ->toBe(['hero' => Storage::disk('assets')->url("hero.$format")]);
});

it('answers the url of each of several assets in the default format of the images.', function (): void {
    Storage::fake('assets');

    $format = config()->string('images.default_format');

    expect(app(AssetHelper::class)(['hero', 'logo']))
        ->toBe([
            'hero' => Storage::disk('assets')->url("hero.$format"),
            'logo' => Storage::disk('assets')->url("logo.$format"),
        ]);
});
