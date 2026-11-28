<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\ImageFormatEnum;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Image;
use Illuminate\Support\Facades\Storage;

final class UpdateUserThumbnail
{
    public function execute(User $user, UploadedFile $thumbnail): void
    {
        $oldThumbnail = $user->thumbnail;
        $format = config()->string('images.default_format');
        $defaultFormat = ImageFormatEnum::from($format);
        $path = $this->getPath($format);

        $defaultFormat->getEncodeMethod(Image::fromUpload($thumbnail))
            ->storeAs($path, disk: 'users');

        // The old thumbnail is deleted only once the new one is stored and saved.
        $user->update(['thumbnail' => $path]);

        if (is_string($oldThumbnail)) {
            Storage::disk('users')->delete($oldThumbnail);
        }
    }

    private function getPath(string $format): string
    {
        $parts = [
            '/',
            str()->random(40),
            '.',
            $format,
        ];

        return str('thumbnails')
            ->append(...$parts)
            ->toString();
    }
}
