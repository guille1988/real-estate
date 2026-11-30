<?php

declare(strict_types=1);

namespace App\Actions;

use App\Exceptions\PropertyImagesNotDeletedException;
use App\Models\Property;
use Illuminate\Support\Facades\Storage;
use Throwable;

final readonly class DestroyImagesOfProperty
{
    /**
     * @throws Throwable
     */
    public function execute(Property $property): void
    {
        $hasBeenDeleted = Storage::disk('images')
            ->deleteDirectory($property->getFolderPath());

        throw_if(! $hasBeenDeleted, PropertyImagesNotDeletedException::class);

        $property->images()->delete();
    }
}
