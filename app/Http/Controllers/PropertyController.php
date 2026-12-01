<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\GetRangeOfMax;
use App\Enums\CacheTagEnum;
use App\Enums\PageEnum;
use App\Enums\PropertyAreaRangeEnum;
use App\Enums\PropertyLocationEnum;
use App\Enums\PropertyMessageBudgetEnum;
use App\Enums\PropertyPriceRangeEnum;
use App\Enums\PropertyRoomEnum;
use App\Enums\PropertyTypeEnum;
use App\Http\Requests\PropertyRequest;
use App\Http\Resources\IndexPropertyResource;
use App\Http\Resources\ShowPropertyResource;
use App\Models\Property;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Inertia\Response;
use Throwable;

final class PropertyController
{
    /**
     * @throws Throwable
     */
    public function index(PropertyRequest $request, GetRangeOfMax $action): Response
    {
        $data = $request->toData();

        $listing = fn (): LengthAwarePaginator => Property::query()
            ->search($data)
            ->paginate(20, page: $data->page)
            ->through(function (Property $property): array {
                return $property->toResource(IndexPropertyResource::class)->resolve();
            });

        $properties = fn (): LengthAwarePaginator => $data->isCacheable()
            ? cache()->rememberUnlessEmpty($data->getCacheKey(), $listing, CacheTagEnum::Properties)
            : $listing();

        // The options spell their numbers in the language of the page, so each language keeps its own.
        $locale = app()->getLocale();

        $bathrooms = fn (): array => cache()->rememberUnlessEmpty(
            "bathrooms_range_$locale",
            fn (): array => $action->execute(PropertyRoomEnum::Bathrooms)->toArray(),
            CacheTagEnum::Properties,
        );

        $bedrooms = fn (): array => cache()->rememberUnlessEmpty(
            "bedrooms_range_$locale",
            fn (): array => $action->execute(PropertyRoomEnum::Bedrooms)->toArray(),
            CacheTagEnum::Properties,
        );

        return inertia()->render(PageEnum::Properties, [
            'properties' => inertia()->scroll($properties),
            'filters' => $data->toFilters(...),
            'areas' => PropertyAreaRangeEnum::toResponse(...),
            'locations' => PropertyLocationEnum::toResponse(...),
            'prices' => PropertyPriceRangeEnum::toResponse(...),
            'types' => PropertyTypeEnum::toResponse(...),
            'budgets' => PropertyMessageBudgetEnum::toResponse(...),
            'bathrooms' => $bathrooms,
            'bedrooms' => $bedrooms,
        ]);
    }

    /**
     * @throws Throwable
     */
    #[Authorize('showPublicly', 'property')]
    public function show(Property $property): Response
    {
        // The property shows its area and the categories of its prices in the language of the page.
        $locale = app()->getLocale();

        $cachedProperty = cache()->rememberWithTtl(
            "property_{$property->uuid}_$locale",
            function () use ($property): JsonResource {
                return $property->load([
                    'amenities',
                    'images',
                    'pricingDetails',
                ])->toResource(ShowPropertyResource::class);
            },
            CacheTagEnum::Properties,
        );

        return inertia()->render(PageEnum::PropertyDetails, [
            'property' => fn (): array => $cachedProperty,
        ]);
    }
}
