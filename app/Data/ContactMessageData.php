<?php

declare(strict_types=1);

namespace App\Data;

use App\Enums\ContactMessageInquiryTypeEnum;
use App\Enums\ContactMessageSourceEnum;

final readonly class ContactMessageData extends AbstractData
{
    public function __construct(
        public string $firstName,
        public string $lastName,
        public string $email,
        public string $phone,
        public ContactMessageInquiryTypeEnum $inquiryType,
        public ContactMessageSourceEnum $source,
        public ?string $message,
        public bool $termsAgreed,
    ) {}

    /**
     * The message as it is stored: agreeing to the terms is not kept.
     *
     * @return array<string, mixed>
     */
    public function toContactMessage(): array
    {
        return collect($this->toArray())
            ->except(['terms_agreed'])
            ->toArray();
    }
}
