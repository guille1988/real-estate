<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\BulkDestroyImages;
use App\Enums\CacheTagEnum;
use App\Http\Requests\Admin\ImageBulkDestroyRequest;
use App\Models\Image;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Attributes\Controllers\Authorize;

final class ImageBulkDestroyController
{
    #[Authorize('bulkDestroy', Image::class)]
    public function __invoke(ImageBulkDestroyRequest $request, BulkDestroyImages $action): RedirectResponse
    {
        $action->execute($request->toData());
        cache()->flushTag(CacheTagEnum::Properties);

        return back();
    }
}
