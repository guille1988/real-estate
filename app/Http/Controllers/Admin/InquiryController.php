<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\PageEnum;
use App\Http\Requests\Admin\InquiryBulkDestroyRequest;
use App\Http\Requests\Admin\InquiryIndexRequest;
use App\Http\Resources\Admin\IndexInquiryResource;
use App\Http\Resources\Admin\ShowInquiryResource;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Inertia\Response;

final class InquiryController
{
    #[Authorize('index', Inquiry::class)]
    public function index(InquiryIndexRequest $request): Response
    {
        $data = $request->toData();

        $inquiries = Inquiry::query()
            ->forIndexing($data)
            ->paginate(9, page: $data->page)
            ->appends($data->toQueryString())
            ->through(function (Inquiry $inquiry): JsonResource {
                return $inquiry->toResource(IndexInquiryResource::class);
            })->toArray();

        return inertia()->render(PageEnum::AdminInquiriesIndex->value, [
            'inquiries' => fn (): array => $inquiries,
        ]);
    }

    #[Authorize('show', 'inquiry')]
    public function show(Inquiry $inquiry): Response
    {
        if ($inquiry->unread()) {
            $inquiry = $inquiry->markAsRead();
        }

        return inertia()->render(PageEnum::AdminInquiriesShow->value, [
            'inquiry' => fn (): JsonResource => $inquiry->toResource(ShowInquiryResource::class),
        ]);
    }

    #[Authorize('bulkDestroy', Inquiry::class)]
    public function bulkDestroy(InquiryBulkDestroyRequest $request): RedirectResponse
    {
        Inquiry::query()
            ->whereIn('uuid', $request->safe()->array('uuids'))
            ->delete();

        return back();
    }

    #[Authorize('destroy', 'inquiry')]
    public function destroy(Inquiry $inquiry): RedirectResponse
    {
        $inquiry->delete();

        return back();
    }
}
