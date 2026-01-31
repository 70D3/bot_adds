<?php

use App\Livewire\Products\Index;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopeeController;
use App\Http\Controllers\SocialAuthController;
use App\Livewire\Shopee\Settings as ShopeeSettings;
use App\Livewire\Templates\Index as TemplatesIndex;
use App\Livewire\Social\Accounts as SocialAccounts;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__ . '/auth.php';

// Jika mau hanya user login yang bisa akses:
Route::middleware(['auth'])->group(function () {
    Route::get('/products', Index::class)->name('products.index');

    Route::get('/templates', TemplatesIndex::class)->name('templates.index');

    Route::get('/shopee/connect', [ShopeeController::class, 'connect'])->name('shopee.connect');

    Route::get('/shopee/callback', [ShopeeController::class, 'callback'])->name('shopee.callback');

    Route::get('/shopee/settings', ShopeeSettings::class)->name('shopee.settings');

    // OAuth Facebook
    Route::get('/social/facebook/connect', [SocialAuthController::class, 'redirectFacebook'])
        ->name('social.facebook.connect');

    Route::get('/social/facebook/callback', [SocialAuthController::class, 'callbackFacebook'])
        ->name('social.facebook.callback');

    // Halaman manajemen akun sosmed
    Route::get('/social/accounts', SocialAccounts::class)
        ->name('social.accounts');
});
