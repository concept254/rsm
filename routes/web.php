<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\TraderController;
use Illuminate\Support\Facades\Route;

// ---- Public website
Route::controller(PublicController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    foreach (['the-market', 'food-and-entertainment', 'car-boot-sale', 'new-traders', 'about', 'faqs', 'getting-here', 'privacy-policy', 'terms'] as $slug) {
        Route::get($slug, 'page')->defaults('slug', $slug);
    }
    Route::get('charities-we-support', 'charities');
    Route::get('traders', 'traders');
    Route::get('traders/{store:slug}', 'trader');
    Route::get('shop', 'shop');
    Route::get('shop/{product:slug}', 'product');
    Route::get('specials', 'specials');
    Route::get('news', 'news');
    Route::get('news/{post:slug}', 'article');
    Route::get('events', 'events');
    Route::get('events/{event:slug}', 'event');
    Route::get('gallery', 'gallery');
    Route::get('search', 'search')->middleware('throttle:60,1');
    Route::get('ads/{ad}/click', 'adClick')->middleware('throttle:30,1');
});

Route::get('contact', [ContactController::class, 'show']);
Route::post('contact', [ContactController::class, 'send'])->middleware('throttle:forms');
Route::post('subscribe', [ContactController::class, 'subscribe'])->middleware('throttle:forms');
Route::get('unsubscribe/{subscriber}', [ContactController::class, 'showUnsubscribe'])->middleware('signed')->name('unsubscribe');
Route::post('unsubscribe/{subscriber}', [ContactController::class, 'unsubscribe'])->middleware('signed');

Route::get('basket', [ShopController::class, 'basket']);
Route::get('basket/items', [ShopController::class, 'lookup'])->middleware('throttle:60,1');
Route::post('checkout', [ShopController::class, 'checkout'])->middleware('throttle:forms');
Route::get('orders/{order:reference}', [ShopController::class, 'order'])->middleware('signed')->name('orders.show');

// Keep links to the old website working.
Route::permanentRedirect('new-traders-2', '/new-traders');
Route::permanentRedirect('trader-app', '/new-traders');
Route::permanentRedirect('gallery-2', '/gallery');
Route::permanentRedirect('contact-2', '/contact');
Route::permanentRedirect('events-listing', '/events');

// ---- Sign in and registration
Route::middleware('guest')->controller(AuthController::class)->group(function () {
    Route::get('login', 'show')->name('login');
    Route::post('login', 'login');
    Route::get('register', 'show')->name('register');
    Route::post('register', 'register')->middleware('throttle:forms');
    Route::get('forgot-password', 'show')->name('password.request');
    Route::post('forgot-password', 'sendReset')->middleware('throttle:forms');
    Route::get('reset-password/{token}', 'showReset')->name('password.reset');
    Route::post('reset-password', 'reset')->middleware('throttle:forms');
});

// ---- Any signed-in person
Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('account', [AccountController::class, 'show']);
    Route::put('account', [AccountController::class, 'update']);
    Route::get('apply', [AccountController::class, 'apply']);
    Route::post('apply', [AccountController::class, 'submitApplication'])->middleware('throttle:forms');

    Route::get('bookings', [BookingController::class, 'index']);
    Route::post('bookings', [BookingController::class, 'store'])->middleware('throttle:forms');
    Route::post('bookings/{booking}/proof', [BookingController::class, 'proof'])->middleware('throttle:forms');
    Route::get('bookings/{booking}/proof', [BookingController::class, 'download']);
    Route::post('bookings/{booking}/cancel', [BookingController::class, 'cancel']);
});

// Dashboard list-and-form screens, shared by traders and the back office.
$manage = function () {
    Route::controller(ResourceController::class)->prefix('manage/{resource}')->group(function () {
        Route::get('/', 'index');
        Route::get('create', 'create');
        Route::post('/', 'store');
        Route::get('{id}/edit', 'edit')->whereNumber('id');
        Route::put('{id}', 'update')->whereNumber('id');
        Route::delete('{id}', 'destroy')->whereNumber('id');
    });
};

// ---- Trader dashboard
Route::middleware(['auth', 'role:trader'])->prefix('trader')->group(function () use ($manage) {
    Route::get('/', [TraderController::class, 'dashboard']);
    Route::get('orders', [TraderController::class, 'orders']);
    Route::patch('order-items/{item}', [TraderController::class, 'updateItem']);
    $manage();
});

// ---- Back office
Route::middleware(['auth', 'role:super_admin,manager,staff'])->prefix('admin')->group(function () use ($manage) {
    Route::get('/', [AdminController::class, 'dashboard']);
    Route::get('enquiries', [AdminController::class, 'enquiries']);
    Route::patch('enquiries/{enquiry}', [AdminController::class, 'toggleEnquiry']);

    Route::middleware('role:super_admin,manager')->group(function () {
        Route::get('approvals', [ApprovalController::class, 'index']);
        Route::post('approvals/{type}/{id}', [ApprovalController::class, 'decide'])->whereNumber('id');
        Route::get('bookings', [AdminController::class, 'bookings']);
        Route::patch('bookings/{booking}', [AdminController::class, 'updateBooking']);
        Route::get('orders', [AdminController::class, 'orders']);
        Route::patch('order-items/{item}', [AdminController::class, 'updateItem']);
        Route::get('subscribers', [AdminController::class, 'subscribers']);
        Route::get('subscribers/export', [AdminController::class, 'exportSubscribers']);
    });

    Route::middleware('role:super_admin')->group(function () {
        Route::get('settings', [AdminController::class, 'settings']);
        Route::put('settings', [AdminController::class, 'saveSettings']);
    });

    $manage();
});

// Unknown addresses get the friendly 404 page.
Route::fallback(fn () => abort(404));
