<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\ContactMessageBulkDestroyRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Attributes\Controllers\Authorize;

final class ContactMessageBulkDestroyController
{
    #[Authorize('bulkDestroy', ContactMessage::class)]
    public function __invoke(ContactMessageBulkDestroyRequest $request): RedirectResponse
    {
        ContactMessage::query()
            ->whereIn('uuid', $request->safe()->array('uuids'))
            ->delete();

        return back();
    }
}
