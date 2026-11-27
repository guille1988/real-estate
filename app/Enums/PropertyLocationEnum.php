<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Traits\TravelsToFrontend;

enum PropertyLocationEnum: string
{
    use TravelsToFrontend;

    case Austin = 'austin';
    case Charlotte = 'charlotte';
    case Chicago = 'chicago';
    case Columbus = 'columbus';
    case Dallas = 'dallas';
    case Denver = 'denver';
    case FortWorth = 'fort_worth';
    case Houston = 'houston';
    case Indianapolis = 'indianapolis';
    case Jacksonville = 'jacksonville';
    case LosAngeles = 'los_angeles';
    case Miami = 'miami';
    case NewYork = 'new_york';
    case Philadelphia = 'philadelphia';
    case Phoenix = 'phoenix';
    case SanDiego = 'san_diego';
    case SanFrancisco = 'san_francisco';
    case SanJose = 'san_jose';
    case Seattle = 'seattle';
    case Washington = 'washington';
}
