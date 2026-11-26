<?php

declare(strict_types=1);

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AmenityController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ImageController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\PricingDetailController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\PropertyController as AdminPropertyController;
use App\Http\Controllers\Admin\PropertyMessageController as AdminPropertyMessageController;
use App\Http\Controllers\Admin\SubscriberController as AdminSubscriberController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\PropertyMessageController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SubscriberController;
use App\Http\Middleware\ClearHistoryMiddleware;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Route;
use Inertia\Middleware\EncryptHistory;

Route::get('', HomeController::class)
    ->name('home');

Route::get('about', AboutController::class)
    ->name('about');

Route::get('services', ServiceController::class)
    ->name('services');

Route::controller(ContactController::class)
    ->prefix('contact')
    ->name('contact.')
    ->group(function (): void {
        Route::get('', 'index')
            ->name('index');

        Route::post('', 'store')
            ->name('store')
            ->middleware(ThrottleRequests::using('form'));
    });

Route::controller(PropertyController::class)
    ->prefix('properties')
    ->name('properties.')
    ->group(function (): void {
        Route::get('', 'index')
            ->name('index');

        Route::get('{property}', 'show')
            ->name('show');

        Route::post('{property}/inquiries', 'inquire')
            ->name('inquiries')
            ->middleware(ThrottleRequests::using('form'));
    });

Route::post('properties/messages', PropertyMessageController::class)
    ->name('properties.messages')
    ->middleware(ThrottleRequests::using('form'));

Route::post('subscribers', SubscriberController::class)
    ->name('subscribers')
    ->middleware(ThrottleRequests::using('form'));

Route::get('admin', AdminController::class)
    ->name('admin');

Route::controller(LoginController::class)
    ->prefix('admin/login')
    ->name('admin.login.')
    ->group(function (): void {
        Route::get('', 'create')
            ->name('create')
            ->middleware(ClearHistoryMiddleware::class);

        Route::post('', 'store')
            ->name('store')
            ->middleware(ThrottleRequests::using('login'));

        Route::delete('', 'destroy')
            ->name('destroy');
    });

Route::middleware([Authenticate::using('web'), EncryptHistory::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('dashboard', DashboardController::class)
            ->name('dashboard');

        Route::controller(ProfileController::class)
            ->prefix('profile')
            ->name('profile.')
            ->group(function (): void {
                Route::get('', 'edit')
                    ->name('edit');

                Route::patch('', 'update')
                    ->name('update');
            });

        Route::resource('properties', AdminPropertyController::class);

        Route::post('properties/bulk-delete', [AdminPropertyController::class, 'bulkDestroy'])
            ->name('properties.bulk-delete');

        Route::resource('images', ImageController::class)
            ->except(['show', 'edit', 'update']);

        Route::patch('images/{image}/default', [ImageController::class, 'markAsDefault'])
            ->name('images.default');

        Route::post('images/bulk-delete', [ImageController::class, 'bulkDestroy'])
            ->name('images.bulk-delete');

        Route::resource('pricing-details', PricingDetailController::class);

        Route::post('pricing-details/bulk-delete', [PricingDetailController::class, 'bulkDestroy'])
            ->name('pricing-details.bulk-delete');

        Route::resource('amenities', AmenityController::class);

        Route::post('amenities/bulk-delete', [AmenityController::class, 'bulkDestroy'])
            ->name('amenities.bulk-delete');

        Route::resource('property-messages', AdminPropertyMessageController::class)
            ->only(['index', 'show', 'destroy']);

        Route::post('property-messages/bulk-delete', [AdminPropertyMessageController::class, 'bulkDestroy'])
            ->name('property-messages.bulk-delete');

        Route::resource('inquiries', InquiryController::class)
            ->only(['index', 'show', 'destroy']);

        Route::post('inquiries/bulk-delete', [InquiryController::class, 'bulkDestroy'])
            ->name('inquiries.bulk-delete');

        Route::resource('contact-messages', ContactMessageController::class)
            ->only(['index', 'show', 'destroy']);

        Route::post('contact-messages/bulk-delete', [ContactMessageController::class, 'bulkDestroy'])
            ->name('contact-messages.bulk-delete');

        Route::resource('subscribers', AdminSubscriberController::class)
            ->only(['index', 'destroy']);

        Route::post('subscribers/bulk-delete', [AdminSubscriberController::class, 'bulkDestroy'])
            ->name('subscribers.bulk-delete');
    });
