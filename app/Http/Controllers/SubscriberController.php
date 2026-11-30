<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\SubscriberRequest;
use App\Models\Subscriber;
use Illuminate\Http\RedirectResponse;

final class SubscriberController
{
    public function __invoke(SubscriberRequest $request): RedirectResponse
    {
        Subscriber::query()
            ->firstOrCreate($request->safe(['email']));

        return back();
    }
}
