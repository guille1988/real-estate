<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\ContactMessageInquiryTypeEnum;
use App\Enums\ContactMessageSourceEnum;
use App\Enums\PageEnum;
use App\Http\Requests\ContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Inertia\Response;
use Throwable;

final class ContactController
{
    /**
     * @throws Throwable
     */
    public function index(): Response
    {
        return inertia()->render(PageEnum::Contact, [
            'assets' => PageEnum::Contact->getAssetUrls(...),
            'inquiry_types' => ContactMessageInquiryTypeEnum::toResponse(...),
            'sources' => ContactMessageSourceEnum::toResponse(...),
        ]);
    }

    public function store(ContactMessageRequest $request): RedirectResponse
    {
        ContactMessage::query()
            ->create($request->toData()->toArray());

        return back();
    }
}
