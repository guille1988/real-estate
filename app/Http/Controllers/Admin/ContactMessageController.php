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
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\Support\Collection;
use Inertia\Response;

final class ContactMessageController
{
    #[Authorize('index', ContactMessage::class)]
    public function index(ContactIndexRequest $request): Response
    {
        $data = $request->toData();

        $contactMessages = ContactMessage::query()
            ->forIndexing($data)
            ->paginate(9, page: $data->page)
            ->appends($data->toQueryString())
            ->through(function (ContactMessage $contactMessage): JsonResource {
                return $contactMessage->toResource(IndexContactMessageResource::class);
            })->toArray();

        return inertia()->render(PageEnum::AdminContactMessagesIndex->value, [
            'contact_messages' => fn (): array => $contactMessages,
            'inquiry_types' => fn (): Collection => ContactMessageInquiryTypeEnum::toResponse(),
            'sources' => fn (): Collection => ContactMessageSourceEnum::toResponse(),
        ]);
    }

    #[Authorize('show', 'contact_message')]
    public function show(ContactMessage $contactMessage): Response
    {
        if ($contactMessage->unread()) {
            $contactMessage = $contactMessage->markAsRead();
        }

        return inertia()->render(PageEnum::AdminContactMessagesShow->value, [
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
