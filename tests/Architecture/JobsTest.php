<?php

declare(strict_types=1);

use Illuminate\Foundation\Bus\Dispatchable;

arch('every job dispatches itself, without new: ConvertImageJob::dispatch(...)')
    ->expect('App\Jobs')
    ->classes()
    ->toUseTrait(Dispatchable::class);

arch('a job is never dispatched through the helpers of the dispatcher')
    ->expect(['dispatch', 'dispatch_sync'])
    ->not->toBeUsed();
