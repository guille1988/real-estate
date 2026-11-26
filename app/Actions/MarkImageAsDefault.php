<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\Image;
use Illuminate\Support\Facades\DB;
use Throwable;

final readonly class MarkImageAsDefault
{
    /**
     * @throws Throwable
     */
    public function execute(Image $image): void
    {
        DB::transaction(function () use ($image): void {
            Image::query()
                ->where('property_id', $image->property_id)
                ->whereKeyNot($image->getKey())
                ->whereDefault()
                ->update(['is_default' => false]);

            $image->update(['is_default' => true]);
        });
    }
}
