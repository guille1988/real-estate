<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\StorePricingDetails;
use App\Actions\UpdatePricingDetail;
use App\Enums\CacheTagEnum;
use App\Enums\PageEnum;
use App\Enums\PricingDetailCategoryEnum;
use App\Http\Requests\Admin\PricingDetailBulkDestroyRequest;
use App\Http\Requests\Admin\PricingDetailIndexRequest;
use App\Http\Requests\Admin\PricingDetailStoreRequest;
use App\Http\Requests\Admin\PricingDetailUpdateRequest;
use App\Http\Resources\Admin\EditPricingDetailResource;
use App\Http\Resources\Admin\IndexPricingDetailResource;
use App\Http\Resources\Admin\SelectPropertyResource;
use App\Http\Resources\Admin\ShowPricingDetailResource;
use App\Models\PricingDetail;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\Support\Collection;
use Inertia\Response;
use Throwable;

final class PricingDetailController
{
    #[Authorize('index', PricingDetail::class)]
    public function index(PricingDetailIndexRequest $request): Response
    {
        $data = $request->toData();

        $pricingDetails = PricingDetail::query()
            ->forIndexing($data)
            ->paginate(7, page: $data->page)
            ->appends($data->toQueryString())
            ->through(function (PricingDetail $pricingDetail): JsonResource {
                return $pricingDetail->toResource(IndexPricingDetailResource::class);
            })->toArray();

        return inertia()->render(PageEnum::AdminPricingDetailsIndex->value, [
            'pricing_details' => fn (): array => $pricingDetails,
            'categories' => fn (): Collection => PricingDetailCategoryEnum::toResponse(),
        ]);
    }

    /**
     * @throws Throwable
     */
    #[Authorize('create', PricingDetail::class)]
    public function create(): Response
    {
        $properties = cache()->rememberWithTtl('admin_property_select', function (): ResourceCollection {
            return Property::query()
                ->get(['uuid', 'title'])
                ->toResourceCollection(SelectPropertyResource::class);
        }, CacheTagEnum::Properties);

        return inertia()->render(PageEnum::AdminPricingDetailsCreate->value, [
            'properties' => fn (): ResourceCollection => $properties,
            'categories' => fn (): Collection => PricingDetailCategoryEnum::toResponse(),
        ]);
    }

    #[Authorize('show', 'pricing_detail')]
    public function show(PricingDetail $pricingDetail): Response
    {
        return inertia()->render(PageEnum::AdminPricingDetailsShow->value, [
            'pricing_detail' => fn (): JsonResource => $pricingDetail->toResource(ShowPricingDetailResource::class),
        ]);
    }

    /**
     * @throws Throwable
     */
    #[Authorize('edit', 'pricing_detail')]
    public function edit(PricingDetail $pricingDetail): Response
    {
        $properties = cache()->rememberWithTtl('admin_property_select', function (): ResourceCollection {
            return Property::query()
                ->get(['uuid', 'title'])
                ->toResourceCollection(SelectPropertyResource::class);
        }, CacheTagEnum::Properties);

        return inertia()->render(PageEnum::AdminPricingDetailsEdit->value, [
            'pricing_detail' => fn (): JsonResource => $pricingDetail->toResource(EditPricingDetailResource::class),
            'categories' => fn (): Collection => PricingDetailCategoryEnum::toResponse(),
            'properties' => fn (): ResourceCollection => $properties,
        ]);
    }

    #[Authorize('store', PricingDetail::class)]
    public function store(PricingDetailStoreRequest $request, StorePricingDetails $action): RedirectResponse
    {
        $action->execute($request->toData());
        cache()->flushTag(CacheTagEnum::Properties);

        return back();
    }

    #[Authorize('bulkDestroy', PricingDetail::class)]
    public function bulkDestroy(PricingDetailBulkDestroyRequest $request): RedirectResponse
    {
        PricingDetail::query()
            ->whereIn('uuid', $request->safe()->array('uuids'))
            ->delete();

        cache()->flushTag(CacheTagEnum::Properties);

        return back();
    }

    #[Authorize('update', 'pricing_detail')]
    public function update(
        PricingDetailUpdateRequest $request,
        PricingDetail $pricingDetail,
        UpdatePricingDetail $action,
    ): RedirectResponse {
        $action->execute($request->toData(), $pricingDetail);
        cache()->flushTag(CacheTagEnum::Properties);

        return back();
    }

    #[Authorize('destroy', 'pricing_detail')]
    public function destroy(PricingDetail $pricingDetail): RedirectResponse
    {
        $pricingDetail->delete();
        cache()->flushTag(CacheTagEnum::Properties);

        return back();
    }
}
