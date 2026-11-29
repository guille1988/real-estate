<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\CacheTagEnum;
use App\Http\Requests\Admin\AmenityBulkDestroyRequest;
use App\Models\Amenity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Attributes\Controllers\Authorize;

final class AmenityBulkDestroyController
{
    #[Authorize('bulkDestroy', Amenity::class)]
    public function __invoke(AmenityBulkDestroyRequest $request): RedirectResponse
    {
        Amenity::query()
            ->whereIn('uuid', $request->safe()->array('uuids'))
            ->delete();

        cache()->flushTag(CacheTagEnum::Properties);

        return back();
    }
}
