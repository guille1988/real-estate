<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\AssetEnum;
use App\Enums\ContactMessageInquiryTypeEnum;
use App\Enums\ContactMessageSourceEnum;
use App\Enums\PageEnum;
use App\Http\Requests\ContactMessageRequest;
use App\Models\ContactMessage;
use App\Models\OfficeLocation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Inertia\Response;
use Throwable;

final class ContactController
{
    /**
     * @throws Throwable
     */
    public function index(): Response
    {
        $assets = cache()
            ->rememberWithTtl('contact_assets', function (): array {
                return AssetEnum::getUrls(
                    AssetEnum::Office,
                    AssetEnum::Team,
                    AssetEnum::WorkingTeam,
                    AssetEnum::TeamManPortrait,
                    AssetEnum::TeamWomanPortrait,
                    AssetEnum::Handshake,
                );
            });

        $officeLocations = cache()
            ->rememberWithTtl('office_locations', function (): ResourceCollection {
                return OfficeLocation::query()
                    ->get([
                        'uuid',
                        'type',
                        'email',
                        'title',
                        'address',
                        'description',
                        'phone',
                        'location',
                        'url',
                    ])->toResourceCollection();
            });

        return inertia()->render(PageEnum::Contact, [
            'assets' => fn (): array => $assets,
            'office_locations' => fn (): array => $officeLocations,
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
