<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Traits\TravelsToFrontend;
use Illuminate\Support\Collection;

enum ContactMessageInquiryTypeEnum: string
{
    use TravelsToFrontend;

    case Buy = 'buy';
    case Sell = 'sell';
    case Rent = 'rent';
    case Other = 'other';

    /**
     * @return Collection<int, array{label: string, value: string}>
     *
     * Returns the label and value response version of all inquiry types.
     */
    public static function toResponse(): Collection
    {
        return collect(self::cases())
            ->map(fn (self $inquiryType): array => [
                'label' => $inquiryType->title(),
                'value' => $inquiryType->toFrontend(),
            ]);
    }

    /*
     * Returns the title version of the type value.
     */
    public function title(): string
    {
        return str($this->value)
            ->replace('_', ' ')
            ->title()
            ->toString();
    }
}
