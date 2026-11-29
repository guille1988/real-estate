<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\SubscriberBulkDestroyRequest;
use App\Models\Subscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Attributes\Controllers\Authorize;

final class SubscriberBulkDestroyController
{
    #[Authorize('bulkDestroy', Subscriber::class)]
    public function __invoke(SubscriberBulkDestroyRequest $request): RedirectResponse
    {
        Subscriber::query()
            ->whereIn('uuid', $request->safe()->array('uuids'))
            ->delete();

        return back();
    }
}
