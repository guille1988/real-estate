<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\ImageQualityEnum;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Image;
use Illuminate\Support\Facades\Storage;

final readonly class UpdateUserThumbnail
{
    // A thumbnail is always shown small, so it is kept in the low quality only.
    public function execute(User $user, UploadedFile $thumbnail): void
    {
        $oldThumbnail = $user->thumbnail;
        $quality = ImageQualityEnum::Low;
        $format = $quality->getFormat();

        $randomName = str()->random(40);
        $fileName = "$randomName{$format->getExtension()}";

        $quality->encode(Image::fromUpload($thumbnail), $format)
            ->storeAs($fileName, disk: 'users');

        // The old thumbnail is deleted only once the new one is stored and saved.
        $user->update(['thumbnail' => $fileName]);

        if (is_string($oldThumbnail)) {
            Storage::disk('users')->delete($oldThumbnail);
        }
    }
}
