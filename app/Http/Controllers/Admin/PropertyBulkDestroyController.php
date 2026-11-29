<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\BulkDestroyProperties;
use App\Enums\CacheTagEnum;
use App\Http\Requests\Admin\PropertyBulkDestroyRequest;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Throwable;

final class PropertyBulkDestroyController
{
    /**
     * @throws Throwable
     */
    #[Authorize('bulkDestroy', Property::class)]
    public function __invoke(PropertyBulkDestroyRequest $request, BulkDestroyProperties $action): RedirectResponse
    {
        $action->execute($request->toData());

        cache()->flushTag(CacheTagEnum::Properties);

        return back();
    }
}
