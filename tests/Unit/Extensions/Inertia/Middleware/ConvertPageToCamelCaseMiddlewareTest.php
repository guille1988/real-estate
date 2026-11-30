<?php

declare(strict_types=1);

use App\Extensions\Inertia\Middleware\ConvertPageToCamelCaseMiddleware;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

use function Pest\Laravel\get;
use function Pest\Laravel\withHeaders;

it('sends a visit its props in camelCase', function (): void {
    $firstVisit = get(route('contact.index'))
        ->viewData('page');

    $response = withHeaders(['X-Inertia' => 'true', 'X-Inertia-Version' => data_get($firstVisit, 'version')])
        ->get(route('contact.index'))
        ->assertOk()
        ->assertJsonStructure(['props' => ['officeLocations', 'inquiryTypes', 'globalAssets']]);

    expect($response->getContent())->toContain('"errors":{}')
        ->not->toContain('office_locations');
});

it('leaves alone a JSON answer that is not an Inertia visit', function (): void {
    $request = Request::create('/up');
    $jsonAnswer = response()->json(['props' => ['office_locations' => []]]);

    $response = app(ConvertPageToCamelCaseMiddleware::class)->handle($request, fn (): JsonResponse => $jsonAnswer);

    expect($response->getContent())->toBe('{"props":{"office_locations":[]}}');
});
