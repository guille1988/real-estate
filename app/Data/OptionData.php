<?php

declare(strict_types=1);

namespace App\Data;

final readonly class OptionData extends AbstractData
{
    public function __construct(
        public string $label,
        public int $value,
    ) {}
}
