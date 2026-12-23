<?php

declare(strict_types=1);

use App\Extensions\Inertia\Converters\RequestConverter;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Inertia\Support\Header;

it('turns the keys the frontend sends into snake_case at every level', function (): void {
    $request = Request::create('/admin/users', 'PUT', [
        'isAdmin' => true,
        'passwordConfirmation' => 'secret_word',
        'profile' => ['firstName' => 'Ada'],
    ]);

    app(RequestConverter::class)->toSnakeCase($request);

    expect($request->all())->toBe([
        'is_admin' => true,
        'password_confirmation' => 'secret_word',
        'profile' => ['first_name' => 'Ada'],
    ]);
});

it('turns the keys of the files into snake_case without copying the files into the input', function (): void {
    $file = UploadedFile::fake()
        ->image('photo.jpg');

    $request = Request::create('/admin/images', 'POST', [
        'newImages' => [['isDefault' => true]],
    ], files: [
        'newImages' => [['mainFile' => $file]],
    ]);

    app(RequestConverter::class)->toSnakeCase($request);

    expect($request->input())->toBe(['new_images' => [['is_default' => true]]])
        ->and($request->allFiles())->toBe(['new_images' => [['main_file' => $file]]])
        ->and($request->inputFileCollisions())->toBeEmpty();
});

it('turns the props a partial reload names in its headers into snake_case', function (): void {
    $request = Request::create('/admin/users');
    $request->headers->set(Header::PARTIAL_ONLY, 'unreadMessages,userRows.items');
    $request->headers->set(Header::PARTIAL_EXCEPT, 'passwordRules');

    app(RequestConverter::class)->toSnakeCase($request);

    expect($request->headers->get(Header::PARTIAL_ONLY))->toBe('unread_messages,user_rows.items')
        ->and($request->headers->get(Header::PARTIAL_EXCEPT))->toBe('password_rules')
        ->and($request->headers->has(Header::RESET))->toBeFalse();
});
