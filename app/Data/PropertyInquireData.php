<?php

declare(strict_types=1);

namespace App\Data;

final readonly class PropertyInquireData extends AbstractData
{
    public function __construct(
        public string $propertyUuid,
        public string $firstName,
        public string $lastName,
        public string $email,
        public string $phone,
        public ?string $message,
        public bool $termsAgreed,
    ) {}

    /**
     * The inquiry as it is stored: the property is its owner, and agreeing to the terms is not kept.
     *
     * @return array<string, mixed>
     */
    public function toInquiry(): array
    {
        return collect($this->toArray())
            ->except(['property_uuid', 'terms_agreed'])
            ->toArray();
    }
}
