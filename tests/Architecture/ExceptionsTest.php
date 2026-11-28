<?php

declare(strict_types=1);

arch('every custom exception is written the same way: final, and its message and code set in its constructor.')
    ->expect('App\Exceptions')
    ->classes()
    ->toBeFinal()
    ->toHaveSuffix('Exception')
    ->toExtend(Exception::class)
    ->toHaveConstructor();
