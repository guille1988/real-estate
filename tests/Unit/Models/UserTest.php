<?php

declare(strict_types=1);

use App\Enums\AssetEnum;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

it('shows the placeholder of a user while they have no thumbnail', function (): void {
    $user = User::factory()->create(['thumbnail' => null]);

    expect($user->getThumbnail())
        ->toBe(AssetEnum::UserPlaceholder->getUrl());
});

it('shows the thumbnail of a user once they have one', function (): void {
    $user = User::factory()->create(['thumbnail' => $thumbnail = 'avatar.webp']);

    expect($user->getThumbnail())
        ->toBe(Storage::disk('users')->url($thumbnail));
});
