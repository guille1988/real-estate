<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\DestroyProperty;
use App\Actions\GetRangeOfMax;
use App\Enums\CacheTagEnum;
use App\Enums\PageEnum;
use App\Enums\PropertyLocationEnum;
use App\Enums\PropertyRoomEnum;
use App\Enums\PropertyTypeEnum;
use App\Http\Requests\Admin\PropertyIndexRequest;
use App\Http\Requests\Admin\PropertyStoreRequest;
use App\Http\Requests\Admin\PropertyUpdateRequest;
use App\Http\Resources\Admin\EditPropertyResource;
use App\Http\Resources\Admin\IndexPropertyResource;
use App\Http\Resources\Admin\ShowPropertyResource;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\Support\Collection;
use Inertia\Response;
use Throwable;

final class PropertyController
{
    /**
     * @throws Throwable
     */
    #[Authorize('index', Property::class)]
    public function index(PropertyIndexRequest $request, GetRangeOfMax $action): Response
    {
        $properties = fn (): LengthAwarePaginator => Property::query()
            ->forIndexing($data = $request->toData())
            ->paginate(7, page: $data->page)
            ->appends($data->toQueryString())
            ->through(fn (Property $property): JsonResource => $property->toResource(IndexPropertyResource::class));

        // The options spell their numbers in the language of the page, so each language keeps its own.
        $locale = app()->getLocale();

        $bathrooms = fn (): Collection => cache()->rememberUnlessEmpty(
            "bathrooms_range_$locale",
            fn (): Collection => $action->execute(PropertyRoomEnum::Bathrooms),
            CacheTagEnum::Properties,
        );

        $bedrooms = fn (): Collection => cache()->rememberUnlessEmpty(
            "bedrooms_range_$locale",
            fn (): Collection => $action->execute(PropertyRoomEnum::Bedrooms),
            CacheTagEnum::Properties,
        );

        return inertia()->render(PageEnum::AdminPropertiesIndex, [
            'properties' => $properties,
            'locations' => PropertyLocationEnum::toResponse(...),
            'types' => PropertyTypeEnum::toResponse(...),
            'bathrooms' => $bathrooms,
            'bedrooms' => $bedrooms,
        ]);
    }

    #[Authorize('create', Property::class)]
    public function create(): Response
    {
        return inertia()->render(PageEnum::AdminPropertiesCreate, [
            'locations' => PropertyLocationEnum::toResponse(...),
            'types' => PropertyTypeEnum::toResponse(...),
        ]);
    }

    #[Authorize('edit', 'property')]
    public function edit(Property $property): Response
    {
        return inertia()->render(PageEnum::AdminPropertiesEdit, [
            'locations' => PropertyLocationEnum::toResponse(...),
            'types' => PropertyTypeEnum::toResponse(...),
            'property' => fn (): JsonResource => $property->toResource(EditPropertyResource::class),
        ]);
    }

    #[Authorize('show', 'property')]
    public function show(Property $property): Response
    {
        return inertia()->render(PageEnum::AdminPropertiesShow, [
            'property' => fn (): JsonResource => $property->toResource(ShowPropertyResource::class),
        ]);
    }

    /**
     * @throws Throwable
     */
    #[Authorize('store', Property::class)]
    public function store(PropertyStoreRequest $request): RedirectResponse
    {
        Property::query()
            ->create($request->toData()->toArray());

        cache()->flushTag(CacheTagEnum::Properties);

        return back();
    }

    #[Authorize('update', 'property')]
    public function update(PropertyUpdateRequest $request, Property $property): RedirectResponse
    {
        $property->update($request->toData()->toArray());

        cache()->flushTag(CacheTagEnum::Properties);

        return back();
    }

    /**
     * @throws Throwable
     */
    #[Authorize('destroy', 'property')]
    public function destroy(Property $property, DestroyProperty $action): RedirectResponse
    {
        $action->execute($property);

        cache()->flushTag(CacheTagEnum::Properties);

        return back();
    }
}
