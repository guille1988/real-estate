<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\InquiryBulkDestroyRequest;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Attributes\Controllers\Authorize;

final class InquiryBulkDestroyController
{
    #[Authorize('bulkDestroy', Inquiry::class)]
    public function __invoke(InquiryBulkDestroyRequest $request): RedirectResponse
    {
        Inquiry::query()
            ->whereIn('uuid', $request->safe()->array('uuids'))
            ->delete();

        return back();
    }
}
