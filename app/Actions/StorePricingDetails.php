<?php

declare(strict_types=1);

namespace App\Actions;

use App\Data\Admin\PricingDetailStoreData;
use App\Models\Property;
use Illuminate\Support\Facades\DB;
use Throwable;

final readonly class StorePricingDetails
{
    /**
     * @throws Throwable
     */
    public function execute(PricingDetailStoreData $data): void
    {
        $pricingDetails = array_map(
            fn (array $pricingDetail): array => $pricingDetail + ['category' => $data->category],
            $data->pricingDetails,
        );

        /**
         * @var Property $property
         */
        $property = Property::query()
            ->firstWhere('uuid', $data->property);

        // The pricing details of a form are stored all of them or none, so sending it again never repeats one.
        DB::transaction(function () use ($property, $pricingDetails): void {
            $property->pricingDetails()
                ->createMany($pricingDetails);
        });
    }
}
