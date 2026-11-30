<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;

it('lists the same environment keys, in the same order, in .env.example and .env.testing', function (): void {
    $example = str(File::get(base_path('.env.example')))->matchAll('/^([A-Z0-9_]+)=/m');
    $testing = str(File::get(base_path('.env.testing')))->matchAll('/^([A-Z0-9_]+)=/m');

    expect($testing->all())->toBe($example->all());
});
