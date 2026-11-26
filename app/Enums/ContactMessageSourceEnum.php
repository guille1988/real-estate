<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Traits\TravelsToFrontend;
use Illuminate\Support\Collection;

enum ContactMessageSourceEnum: string
{
    use TravelsToFrontend;

    case Search = 'search';
    case Social = 'social';
    case Referral = 'referral';
    case Other = 'other';

    /**
     * @return Collection<int, array{label: string, value: string}>
     *
     * Returns the label and value response version of all sources.
     */
    public static function toResponse(): Collection
    {
        return collect(self::cases())
            ->map(fn (self $source): array => [
                'label' => $source->title(),
                'value' => $source->toFrontend(),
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
