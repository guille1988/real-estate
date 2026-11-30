<?php

declare(strict_types=1);

use App\Data\AbstractData;

arch()
    ->preset()
    ->php();

arch()
    ->preset()
    ->security();

// The traits the enums, the data objects and the models share live next to them, in a Traits folder.
arch()
    ->preset()
    ->laravel()
    ->ignoring(['App\Enums\Traits', 'App\Data\Traits', 'App\Models\Traits']);

// AbstractData is the one base class: every data object extends it to get from() and toArray().
arch()
    ->preset()
    ->strict()
    ->ignoring(AbstractData::class);
