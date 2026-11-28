<?php

declare(strict_types=1);

namespace App\Actions;

use App\Data\Admin\ImageStoreData;
use App\Data\Admin\UploadedImageData;
use App\Models\Property;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

final readonly class StoreImages
{
    public function __construct(private StoreImageToProperty $action) {}

    /**
     * @throws Throwable
     */
    public function execute(ImageStoreData $data): void
    {
        /**
         * @var Property $property
         */
        $property = Property::query()
            ->firstWhere('uuid', $data->property);

        $disk = Storage::disk('images');
        $folder = $property->getFolderPathForNewImages();
        $filesBeforeTheUpload = $disk->files($folder);

        try {
            DB::beginTransaction();

            // Maintains one default image per property.
            if ($data->containsDefaultImage()) {
                $property->setAllImagesAsNonDefault();
            }

            $data->images->each(function (UploadedImageData $image) use ($property): void {
                $this->action->execute($property, $image);
            });

            DB::commit();
        } catch (Throwable $throwable) {
            DB::rollBack();

            $disk->delete(array_diff($disk->files($folder), $filesBeforeTheUpload));

            throw $throwable;
        }
    }
}
