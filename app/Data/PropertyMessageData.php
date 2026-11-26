<?php

declare(strict_types=1);

namespace App\Data;

use App\Enums\PropertyLocationEnum;
use App\Enums\PropertyMessageBudgetEnum;
use App\Enums\PropertyTypeEnum;

final readonly class PropertyMessageData extends AbstractData
{
    public function __construct(
        public string $firstName,
        public string $lastName,
        public string $email,
        public string $phone,
        public PropertyLocationEnum $location,
        public PropertyTypeEnum $propertyType,
        public PropertyMessageBudgetEnum $budget,
        public int $bedrooms,
        public int $bathrooms,
        public ?string $message,
        public bool $termsAgreed,
    ) {}

    /**
     * The message as it is stored: agreeing to the terms is not kept.
     *
     * @return array<string, mixed>
     */
    public function toPropertyMessage(): array
    {
        return collect($this->toArray())
            ->except(['terms_agreed'])
            ->toArray();
    }
}
