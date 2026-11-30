<?php

declare(strict_types=1);

use App\Providers\AppServiceProvider;
use App\Providers\HeadServiceProvider;
use App\Providers\HorizonServiceProvider;
use App\Providers\InertiaServiceProvider;

return [
    AppServiceProvider::class,
    HeadServiceProvider::class,
    HorizonServiceProvider::class,
    InertiaServiceProvider::class,
];
