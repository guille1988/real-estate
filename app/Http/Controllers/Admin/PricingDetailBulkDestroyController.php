<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\CacheTagEnum;
use App\Http\Requests\Admin\PricingDetailBulkDestroyRequest;
use App\Models\PricingDetail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Attributes\Controllers\Authorize;

final class PricingDetailBulkDestroyController
{
    #[Authorize('bulkDestroy', PricingDetail::class)]
    public function __invoke(PricingDetailBulkDestroyRequest $request): RedirectResponse
    {
        PricingDetail::query()
            ->whereIn('uuid', $request->safe()->array('uuids'))
            ->delete();

        cache()->flushTag(CacheTagEnum::Properties);

        return back();
    }
}
