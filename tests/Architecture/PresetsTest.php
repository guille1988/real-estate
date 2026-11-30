<?php

declare(strict_types=1);

use App\Data\AbstractData;

// AbstractData is the one base class: every data object extends it to get from() and toArray().
arch()->preset()->strict()->ignoring(AbstractData::class);
