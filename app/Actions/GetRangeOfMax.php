<?php

declare(strict_types=1);

namespace App\Actions;

use App\Data\OptionData;
use App\Enums\PropertyRoomEnum;
use App\Models\Property;
use Illuminate\Support\Collection;
use Illuminate\Support\Number;

final readonly class GetRangeOfMax
{
    /**
     * @return Collection<int, OptionData>
     */
    public function execute(PropertyRoomEnum $room): Collection
    {
        $maxNumber = Property::query()
            ->max($room->value);

        // Without properties there is no maximum, so there are no options to offer.
        if (is_null($maxNumber)) {
            return collect();
        }

        /**
         * @var int $maxNumber
         */
        return collect(range(1, $maxNumber))
            ->map(function (int $number): OptionData {
                /**
                 * @var string $label
                 */
                $label = Number::spell($number);

                return OptionData::from([
                    'label' => str($label)
                        ->ucfirst()
                        ->toString(),
                    'value' => $number,
                ]);
            });
    }
}
