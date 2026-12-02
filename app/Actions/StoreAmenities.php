<?php

declare(strict_types=1);

namespace App\Actions;

use App\Data\Admin\AmenityStoreData;
use App\Models\Property;
use Illuminate\Support\Facades\DB;
use Throwable;

final readonly class StoreAmenities
{
    /**
     * @throws Throwable
     */
    public function execute(AmenityStoreData $data): void
    {
        /**
         * @var Property $property
         */
        $property = Property::query()
            ->firstWhere('uuid', $data->property);

        // The amenities of a form are stored all of them or none, so sending it again never repeats one.
        DB::transaction(function () use ($property, $data): void {
            $property->amenities()
                ->createMany($data->amenities);
        });
    }
}
