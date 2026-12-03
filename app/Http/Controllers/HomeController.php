<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\CacheTagEnum;
use App\Enums\PageEnum;
use App\Enums\PeopleGroupEnum;
use App\Http\Requests\HomeRequest;
use App\Http\Resources\IndexPropertyResource;
use App\Models\Property;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;
use Inertia\Response;
use Throwable;

final class HomeController
{
    /**
     * @throws Throwable
     */
    public function __invoke(HomeRequest $request): Response
    {
        $properties = fn (): LengthAwarePaginator => cache()->rememberUnlessEmpty(
            ($data = $request->toData())->getCacheKey(),
            fn (): LengthAwarePaginator => Property::query()
                ->featured()
                ->paginate(20, page: $data->page)
                ->through(fn (Property $property): JsonResource => $property->toResource(IndexPropertyResource::class)),
            CacheTagEnum::Properties,
        );

        return inertia()->render(PageEnum::Home, [
            'assets' => PageEnum::Home->getAssetUrls(...),
            'properties' => inertia()->scroll($properties),
            'testimonial_photos' => PeopleGroupEnum::Testimonials->getPhotoUrls(...),
        ]);
    }
}
