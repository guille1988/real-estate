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
    /*
     * Returns the path where the thumbnail will be stored.
     */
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

    public function execute(User $user, UploadedFile $thumbnail): void
    {
        /*
         * First, we save the old thumbnail and
         * prepare everything to process the new one.
         */
        $oldThumbnail = $user->thumbnail;
        $format = config()->string('images.default_format');
        $defaultFormat = ImageFormatEnum::from($format);
        $path = $this->getPath($format);

        /*
         * Second, we encode the thumbnail in the
         * format of the application and store it.
         */
        $defaultFormat->getEncodeMethod(Image::fromUpload($thumbnail))
            ->storeAs($path, disk: 'users');

        /*
         * At last, we update the user's thumbnail
         * and gracefully delete the old one if exists,
         * once we know everything went well.
         */
        $user->update(['thumbnail' => $path]);

        if (is_string($oldThumbnail)) {
            Storage::disk('users')->delete($oldThumbnail);
        }
    }
}
