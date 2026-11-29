<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\PropertyMessageBulkDestroyRequest;
use App\Models\PropertyMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Attributes\Controllers\Authorize;

final class PropertyMessageBulkDestroyController
{
    #[Authorize('bulkDestroy', PropertyMessage::class)]
    public function __invoke(PropertyMessageBulkDestroyRequest $request): RedirectResponse
    {
        PropertyMessage::query()
            ->whereIn('uuid', $request->safe()->array('uuids'))
            ->delete();

        return back();
    }
}
