<?php

declare(strict_types=1);

namespace App\Actions;

use App\Data\OptionData;
use App\Models\Property;
use Illuminate\Support\Collection;
use Illuminate\Support\Number;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

final class GetRangeOfMax
{
    /**
     * @var array<int, string>
     */
    private array $permittedFields = [
        'bedrooms',
        'bathrooms',
    ];

    /**
     * @return Collection<int, OptionData>
     *
     * @throws Throwable
     *
     * Generate a range of label value numbers.
     */
    public function execute(string $field): Collection
    {
        throw_if(
            ! in_array($field, $this->permittedFields, true),
            InvalidArgumentException::class,
            "The field $field is not permitted.",
            Response::HTTP_UNPROCESSABLE_ENTITY,
        );

        $maxNumber = Property::query()
            ->max($field);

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
                    'label' => ucfirst($label),
                    'value' => $number,
                ]);
            });
    }
}
