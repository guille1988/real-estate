<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\Property;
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
     * @return array<int, array{label: string, value: int}>
     *
     * @throws Throwable
     *
     * Generate a range of label value numbers.
     */
    public function execute(string $field): array
    {
        throw_if(
            ! in_array($field, $this->permittedFields),
            InvalidArgumentException::class,
            "The field $field is not permitted.",
            Response::HTTP_UNPROCESSABLE_ENTITY,
        );

        $cacheKey = "max_$field";

        $maxNumber = cache()->get($cacheKey);

        if ($maxNumber === null) {
            $maxNumber = Property::max($field);

            /*
             * Without properties there is no maximum, so there are no options to offer.
             * Nothing is cached: the first property must not find an empty range.
             */
            if ($maxNumber === null) {
                return [];
            }

            cache()->forever($cacheKey, $maxNumber);
        }

        /**
         * @var int $maxNumber
         */
        return array_map(function (int $number): array {
            /**
             * @var string $label
             */
            $label = Number::spell($number);

            return [
                'label' => ucfirst($label),
                'value' => $number,
            ];
        }, range(1, $maxNumber));
    }
}
