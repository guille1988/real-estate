<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\ContactMessageInquiryTypeEnum;
use App\Enums\ContactMessageSourceEnum;
use App\Enums\PageEnum;
use App\Http\Requests\Admin\ContactIndexRequest;
use App\Http\Requests\Admin\ContactMessageBulkDestroyRequest;
use App\Http\Resources\Admin\IndexContactMessageResource;
use App\Http\Resources\Admin\ShowContactMessageResource;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Inertia\Response;

final class ContactMessageController
{
    #[Authorize('index', ContactMessage::class)]
    public function index(ContactIndexRequest $request): Response
    {
        $contactMessages = fn (): LengthAwarePaginator => ContactMessage::query()
            ->forIndexing($data = $request->toData())
            ->paginate(9, page: $data->page)
            ->appends($data->toQueryString())
            ->through(fn (ContactMessage $contactMessage): JsonResource => $contactMessage->toResource(IndexContactMessageResource::class));

        return inertia()->render(PageEnum::AdminContactMessagesIndex, [
            'contact_messages' => $contactMessages,
            'inquiry_types' => ContactMessageInquiryTypeEnum::toResponse(...),
            'sources' => ContactMessageSourceEnum::toResponse(...),
        ]);
    }

    #[Authorize('show', 'contact_message')]
    public function show(ContactMessage $contactMessage): Response
    {
        if ($contactMessage->unread()) {
            $contactMessage = $contactMessage->markAsRead();
        }

        return inertia()->render(PageEnum::AdminContactMessagesShow, [
            'contact_message' => fn (): JsonResource => $contactMessage->toResource(ShowContactMessageResource::class),
        ]);
    }

    #[Authorize('bulkDestroy', ContactMessage::class)]
    public function bulkDestroy(ContactMessageBulkDestroyRequest $request): RedirectResponse
    {
        ContactMessage::query()
            ->whereIn('uuid', $request->safe()->array('uuids'))
            ->delete();

        return back();
    }

    #[Authorize('destroy', 'contact_message')]
    public function destroy(ContactMessage $contactMessage): RedirectResponse
    {
        $contactMessage->delete();

        return back();
    }
}
