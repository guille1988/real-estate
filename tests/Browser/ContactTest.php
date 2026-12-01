<?php

declare(strict_types=1);

use App\Enums\ContactMessageInquiryTypeEnum;
use App\Enums\ContactMessageSourceEnum;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Http;

it('lets a visitor send a message from the contact page', function (): void {
    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => true])]);

    $page = visit(route('contact.index'))
        ->type('#firstName', 'Ada')
        ->type('#lastName', 'Lovelace')
        ->type('#email', 'ada@example.com')
        ->type('#phone', '1234567890')
        ->select('#inquiryType', ContactMessageInquiryTypeEnum::Buy->toFrontend())
        ->select('#source', ContactMessageSourceEnum::Referral->toFrontend())
        ->type('#message', 'I would like to buy a house.')
        ->check('#terms');

    // The widget hands over its token a moment after it appears.
    $page->script(<<<'JS'
        new Promise((resolve, reject) => {
            const giveUp = setTimeout(() => reject(new Error('The captcha widget never handed over a token.')), 15000);
            const waitForToken = () => document.querySelector('#lets-connect [name="captchaToken"]').value !== ''
                ? resolve(clearTimeout(giveUp))
                : requestAnimationFrame(waitForToken);

            waitForToken();
        })
        JS);

    $page->press(__('contact.form.submit'))
        ->assertSee(__('contact.form.sent'))
        ->assertNoJavaScriptErrors();

    $message = ContactMessage::query()->sole();

    expect($message->email)->toBe('ada@example.com')
        ->and($message->inquiry_type)->toBe(ContactMessageInquiryTypeEnum::Buy)
        ->and($message->source)->toBe(ContactMessageSourceEnum::Referral);
});

it('shows a visitor why the message was not sent, and keeps what they wrote', function (): void {
    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => true])]);

    $page = visit(route('contact.index'))
        ->type('#firstName', 'Ada')
        ->type('#email', 'ada@example.com')
        ->check('#terms');

    // The widget hands over its token a moment after it appears.
    $page->script(<<<'JS'
        new Promise((resolve, reject) => {
            const giveUp = setTimeout(() => reject(new Error('The captcha widget never handed over a token.')), 15000);
            const waitForToken = () => document.querySelector('#lets-connect [name="captchaToken"]').value !== ''
                ? resolve(clearTimeout(giveUp))
                : requestAnimationFrame(waitForToken);

            waitForToken();
        })
        JS);

    $page->press(__('contact.form.submit'))
        ->assertSee(__('validation.required', ['attribute' => __('validation.attributes.last_name')]))
        ->assertValue('#firstName', 'Ada')
        ->assertNoJavaScriptErrors();

    expect(ContactMessage::query()->count())->toBe(0);
});
