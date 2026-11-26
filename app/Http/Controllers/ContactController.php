<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\ContactMessageInquiryTypeEnum;
use App\Enums\ContactMessageSourceEnum;
use App\Enums\PageEnum;
use App\Http\Requests\ContactMessageRequest;
use App\Models\ContactMessage;
use App\Models\OfficeLocation;
use App\Support\AssetHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Collection;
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

                /**
                 * @var array<string, string> $assets
                 */
                $assets = app()->call(AssetHelper::class, [
                    'asset' => [
                        'office',
                        'team',
                        'working_team',
                        'team_man_portrait',
                        'team_woman_portrait',
                        'handshake',
                    ],
                ]);

                return $assets;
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

        return inertia()->render(PageEnum::Contact->value, [
            'assets' => fn (): array => $assets,
            'office_locations' => fn (): ResourceCollection => $officeLocations,
            'inquiry_types' => fn (): Collection => ContactMessageInquiryTypeEnum::toResponse(),
            'sources' => fn (): Collection => ContactMessageSourceEnum::toResponse(),
        ]);
    }

    public function store(ContactMessageRequest $request): RedirectResponse
    {
        ContactMessage::query()
            ->create($request->toData()->toArray());

        return back();
    }
}
