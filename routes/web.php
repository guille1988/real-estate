<?php

declare(strict_types=1);

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AmenityBulkDestroyController;
use App\Http\Controllers\Admin\AmenityController;
use App\Http\Controllers\Admin\AppearanceController as AdminAppearanceController;
use App\Http\Controllers\Admin\ContactMessageBulkDestroyController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ImageBulkDestroyController;
use App\Http\Controllers\Admin\ImageController;
use App\Http\Controllers\Admin\ImageMarkAsDefaultController;
use App\Http\Controllers\Admin\InquiryBulkDestroyController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\LocaleController as AdminLocaleController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\PricingDetailBulkDestroyController;
use App\Http\Controllers\Admin\PricingDetailController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\PropertyBulkDestroyController;
use App\Http\Controllers\Admin\PropertyController as AdminPropertyController;
use App\Http\Controllers\Admin\PropertyMessageBulkDestroyController;
use App\Http\Controllers\Admin\PropertyMessageController as AdminPropertyMessageController;
use App\Http\Controllers\Admin\SubscriberBulkDestroyController;
use App\Http\Controllers\Admin\SubscriberController as AdminSubscriberController;
use App\Http\Controllers\Admin\TwoFactorChallengeController;
use App\Http\Controllers\AppearanceController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\PropertyInquiryController;
use App\Http\Controllers\PropertyMessageController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SubscriberController;
use App\Http\Middleware\ClearHistoryMiddleware;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Auth\Middleware\RequirePassword;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Route;
use Inertia\Middleware\EncryptHistory;
use Laravel\Fortify\Http\Controllers\ConfirmablePasswordController;
use Laravel\Fortify\Http\Controllers\ConfirmedPasswordStatusController;
use Laravel\Fortify\Http\Controllers\ConfirmedTwoFactorAuthenticationController;
use Laravel\Fortify\Http\Controllers\RecoveryCodeController;
use Laravel\Fortify\Http\Controllers\TwoFactorAuthenticatedSessionController;
use Laravel\Fortify\Http\Controllers\TwoFactorAuthenticationController;
use Laravel\Fortify\Http\Controllers\TwoFactorQrCodeController;
use Laravel\Fortify\Http\Controllers\TwoFactorSecretKeyController;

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
    });

Route::post('properties/{property}/inquiries', PropertyInquiryController::class)
    ->name('properties.inquiries')
    ->middleware(ThrottleRequests::using('form'));

Route::post('properties/messages', PropertyMessageController::class)
    ->name('properties.messages')
    ->middleware(ThrottleRequests::using('form'));

Route::post('subscribers', SubscriberController::class)
    ->name('subscribers')
    ->middleware(ThrottleRequests::using('form'));

Route::controller(AppearanceController::class)
    ->prefix('appearance')
    ->name('appearance.')
    ->group(function (): void {
        Route::put('', 'update')
            ->name('update');
    });

Route::controller(LocaleController::class)
    ->prefix('locale')
    ->name('locale.')
    ->group(function (): void {
        Route::put('', 'update')
            ->name('update');
    });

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

// Fortify names these two routes itself and redirects to them by these names.
Route::controller(TwoFactorChallengeController::class)
    ->prefix('admin/two-factor-challenge')
    ->name('two-factor.')
    ->group(function (): void {
        Route::get('', 'create')
            ->name('login')
            ->middleware(ClearHistoryMiddleware::class);
    });

Route::controller(TwoFactorAuthenticatedSessionController::class)
    ->prefix('admin/two-factor-challenge')
    ->name('two-factor.login.')
    ->group(function (): void {
        Route::post('', 'store')
            ->name('store')
            ->middleware(ThrottleRequests::using('two-factor'));
    });

Route::middleware([Authenticate::using('web'), EncryptHistory::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('dashboard', DashboardController::class)
            ->name('dashboard');

        Route::controller(AdminAppearanceController::class)
            ->prefix('appearance')
            ->name('appearance.')
            ->group(function (): void {
                Route::put('', 'update')
                    ->name('update');
            });

        Route::controller(AdminLocaleController::class)
            ->prefix('locale')
            ->name('locale.')
            ->group(function (): void {
                Route::put('', 'update')
                    ->name('update');
            });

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

        Route::post('properties/bulk-delete', PropertyBulkDestroyController::class)
            ->name('properties.bulk-delete');

        Route::resource('images', ImageController::class)
            ->except(['show', 'edit', 'update']);

        Route::patch('images/{image}/default', ImageMarkAsDefaultController::class)
            ->name('images.default');

        Route::post('images/bulk-delete', ImageBulkDestroyController::class)
            ->name('images.bulk-delete');

        Route::resource('pricing-details', PricingDetailController::class);

        Route::post('pricing-details/bulk-delete', PricingDetailBulkDestroyController::class)
            ->name('pricing-details.bulk-delete');

        Route::resource('amenities', AmenityController::class);

        Route::post('amenities/bulk-delete', AmenityBulkDestroyController::class)
            ->name('amenities.bulk-delete');

        Route::resource('property-messages', AdminPropertyMessageController::class)
            ->only(['index', 'show', 'destroy']);

        Route::post('property-messages/bulk-delete', PropertyMessageBulkDestroyController::class)
            ->name('property-messages.bulk-delete');

        Route::resource('inquiries', InquiryController::class)
            ->only(['index', 'show', 'destroy']);

        Route::post('inquiries/bulk-delete', InquiryBulkDestroyController::class)
            ->name('inquiries.bulk-delete');

        Route::resource('contact-messages', ContactMessageController::class)
            ->only(['index', 'show', 'destroy']);

        Route::post('contact-messages/bulk-delete', ContactMessageBulkDestroyController::class)
            ->name('contact-messages.bulk-delete');

        Route::resource('subscribers', AdminSubscriberController::class)
            ->only(['index', 'destroy']);

        Route::post('subscribers/bulk-delete', SubscriberBulkDestroyController::class)
            ->name('subscribers.bulk-delete');

        Route::controller(ConfirmablePasswordController::class)
            ->prefix('confirm-password')
            ->name('password-confirmation.')
            ->group(function (): void {
                Route::get('', 'show')
                    ->name('show');

                Route::post('', 'store')
                    ->name('store')
                    ->middleware(ThrottleRequests::using('login'));
            });

        Route::controller(ConfirmedPasswordStatusController::class)
            ->prefix('confirmed-password-status')
            ->name('password-confirmation-status.')
            ->group(function (): void {
                Route::get('', 'show')
                    ->name('show');
            });
    });

// Turning the second step on or off, or reading its secrets, asks again for the password first.
Route::middleware([
    Authenticate::using('web'),
    EncryptHistory::class,
    RequirePassword::using('admin.password-confirmation.show'),
])
    ->prefix('admin/two-factor')
    ->name('admin.two-factor.')
    ->group(function (): void {
        Route::controller(TwoFactorAuthenticationController::class)
            ->prefix('authentication')
            ->name('authentication.')
            ->group(function (): void {
                Route::post('', 'store')
                    ->name('store');

                Route::delete('', 'destroy')
                    ->name('destroy');
            });

        Route::controller(ConfirmedTwoFactorAuthenticationController::class)
            ->prefix('confirmation')
            ->name('confirmation.')
            ->group(function (): void {
                Route::post('', 'store')
                    ->name('store');
            });

        Route::controller(TwoFactorQrCodeController::class)
            ->prefix('qr-code')
            ->name('qr-code.')
            ->group(function (): void {
                Route::get('', 'show')
                    ->name('show');
            });

        Route::controller(TwoFactorSecretKeyController::class)
            ->prefix('secret-key')
            ->name('secret-key.')
            ->group(function (): void {
                Route::get('', 'show')
                    ->name('show');
            });

        Route::controller(RecoveryCodeController::class)
            ->prefix('recovery-codes')
            ->name('recovery-codes.')
            ->group(function (): void {
                Route::get('', 'index')
                    ->name('index');

                Route::post('', 'store')
                    ->name('store');
            });
    });
