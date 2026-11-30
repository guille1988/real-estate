<?php

declare(strict_types=1);

use App\Enums\ContactMessageInquiryTypeEnum;
use App\Enums\ContactMessageSourceEnum;
use App\Models\ContactMessage;

it('lets a visitor send a message from the contact page', function (): void {
    visit(route('contact.index'))
        ->type('#firstName', 'Ada')
        ->type('#lastName', 'Lovelace')
        ->type('#email', 'ada@example.com')
        ->type('#phone', '1234567890')
        ->select('#inquiryType', ContactMessageInquiryTypeEnum::Buy->toFrontend())
        ->select('#source', ContactMessageSourceEnum::Referral->toFrontend())
        ->type('#message', 'I would like to buy a house.')
        ->check('#terms')
        ->press('Send Your Message')
        ->assertSee('Thank you for contacting us. We will get back to you as soon as possible.')
        ->assertNoJavaScriptErrors();

    $message = ContactMessage::query()->sole();

    expect($message->email)->toBe('ada@example.com')
        ->and($message->inquiry_type)->toBe(ContactMessageInquiryTypeEnum::Buy)
        ->and($message->source)->toBe(ContactMessageSourceEnum::Referral);
});

it('shows a visitor why the message was not sent, and keeps what they wrote', function (): void {
    visit(route('contact.index'))
        ->type('#firstName', 'Ada')
        ->type('#email', 'ada@example.com')
        ->check('#terms')
        ->press('Send Your Message')
        ->assertSee('The last name field is required.')
        ->assertValue('#firstName', 'Ada')
        ->assertNoJavaScriptErrors();

    expect(ContactMessage::query()->count())->toBe(0);
});
