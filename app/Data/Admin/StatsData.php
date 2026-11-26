<?php

declare(strict_types=1);

namespace App\Data\Admin;

use App\Data\AbstractData;
use App\Enums\ChangeTypeEnum;

final readonly class StatsData extends AbstractData
{
    public function __construct(
        public string $name,
        public string $stat,
        public string $previousStat,
        public ?string $change,
        public ?ChangeTypeEnum $changeType
    ) {}

    /**
     * The stat as the dashboard shows it.
     *
     * @return array{name: string, stat: string, previous_stat: string, change: ?string, change_type: ?string}
     */
    public function toStat(): array
    {
        return [
            'name' => $this->name,
            'stat' => $this->stat,
            'previous_stat' => $this->previousStat,
            'change' => $this->change,
            'change_type' => $this->changeType?->toFrontend(),
        ];
    }
}
