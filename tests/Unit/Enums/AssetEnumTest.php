<?php

declare(strict_types=1);

use App\Enums\AssetEnum;
use Illuminate\Support\Facades\Storage;

it('has a case for every fixed image of the assets disk and a file for every case, in the default format of the images', function (): void {
    $format = config()->string('images.default_format');

    $files = collect(AssetEnum::cases())
        ->map(fn (AssetEnum $asset): string => "$asset->value.$format");

    $stored = collect(Storage::disk('assets')->files())
        ->reject(fn (string $file): bool => str($file)->startsWith('.'));

    expect($files->all())->toEqualCanonicalizing($stored->all());
});

it('answers the url of each image under the name of its file', function (): void {
    expect(AssetEnum::getUrls(AssetEnum::Office, AssetEnum::Team))
        ->toBe([
            AssetEnum::Office->value => AssetEnum::Office->getUrl(),
            AssetEnum::Team->value => AssetEnum::Team->getUrl(),
        ]);
});
