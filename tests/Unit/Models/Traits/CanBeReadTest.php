<?php

declare(strict_types=1);

use App\Enums\LocaleEnum;
use App\Models\ContactMessage;
use App\Models\Inquiry;
use App\Models\PropertyMessage;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Model;

it('says in the language of the panel that a message was sent without text', function (string $model): void {
    app()->setLocale(LocaleEnum::Spanish->value);

    /** @var Factory<Model> $factory */
    $factory = $model::factory();

    /** @var ContactMessage|Inquiry|PropertyMessage $message */
    $message = $factory->create(['message' => null]);

    expect($message->getMessage())->toBe(trans('admin.messages.empty', [], LocaleEnum::Spanish->value));
})->with([ContactMessage::class, Inquiry::class, PropertyMessage::class]);
