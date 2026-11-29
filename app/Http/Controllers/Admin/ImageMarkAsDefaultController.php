<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\MarkImageAsDefault;
use App\Enums\CacheTagEnum;
use App\Models\Image;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Throwable;

final class ImageMarkAsDefaultController
{
    /**
     * @throws Throwable
     */
    #[Authorize('markAsDefault', 'image')]
    public function __invoke(Image $image, MarkImageAsDefault $action): RedirectResponse
    {
        $action->execute($image);
        cache()->flushTag(CacheTagEnum::Properties);

        return back();
    }
}
