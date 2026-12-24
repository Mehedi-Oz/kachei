<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\VerificationQueueController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public (Client / Vendor)
|--------------------------------------------------------------------------
*/

Route::view('/', 'public.home')->name('public.home');

Route::get('/home', fn (Request $request) => redirect()->route($request->user()->redirectHomeRoute()))
    ->middleware(['auth'])
    ->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'createCustomer'])->name('register.customer.show');
    Route::post('/register', [RegisterController::class, 'storeCustomer'])
        ->middleware('throttle:register')
        ->name('register.customer.store');
    Route::post('/register/vendor', [RegisterController::class, 'storeVendor'])
        ->middleware('throttle:register')
        ->name('register.vendor.store');
});

Route::get('/register/vendor', [RegisterController::class, 'createVendor'])->name('register.vendor.show');

Route::view('/customer', 'customer.dashboard')->name('customer.dashboard');
Route::view('/vendor', 'vendor.dashboard')->name('vendor.dashboard');

/*
|--------------------------------------------------------------------------
| Support
|--------------------------------------------------------------------------
*/

Route::view('/support', 'support.dashboard')->name('support.dashboard');

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

Route::view('/admin', 'admin.dashboard')->name('admin.dashboard');

Route::get('/admin/verifications', [VerificationQueueController::class, 'index'])->name('admin.verifications.index');
Route::get('/admin/verifications/{vendor}', [VerificationQueueController::class, 'show'])->name('admin.verifications.show');
Route::get('/admin/verifications/{vendor}/documents/{document}', [VerificationQueueController::class, 'document'])->name('admin.verifications.document');
