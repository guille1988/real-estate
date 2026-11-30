<?php

declare(strict_types=1);

arch('a controller receives the request it needs as a parameter, never through the request() helper')
    ->expect('App\Http\Controllers')
    ->not->toUse('request');
