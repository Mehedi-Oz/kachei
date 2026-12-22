<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public (Client / Vendor)
|--------------------------------------------------------------------------
*/

Route::view('/', 'client-vendor.home')->name('public.home');

Route::get('/home', fn(Request $request) => redirect()->route($request->user()->redirectHomeRoute()))
    ->middleware(['auth'])
    ->name('home');

Route::view('/customer', 'client-vendor.dashboard.customer')->name('customer.dashboard');
Route::view('/vendor', 'client-vendor.dashboard.customer')->name('vendor.dashboard');

/*
|--------------------------------------------------------------------------
| Support
|--------------------------------------------------------------------------
*/

Route::view('/support/login', 'support.auth.login')
    ->name('support.login');

Route::view('/support/forgot-password', 'support.auth.forgot-password')
    ->name('support.password.request');

Route::view('/support/activate', 'support.auth.activate')
    ->name('support.activate');

Route::view('/support', 'support.dashboard')->name('support.dashboard');

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

Route::view('/admin/login', 'admin.auth.login')
    ->name('admin.login');

Route::view('/admin/forgot-password', 'admin.auth.forgot-password')
    ->name('admin.password.request');

Route::view('/admin/activate', 'admin.auth.activate')
    ->name('admin.activate');

Route::view('/admin/setup', 'admin.auth.initial-setup')
    ->name('admin.setup');

Route::view('/admin', 'admin.dashboard')->name('admin.dashboard');

Route::view('/admin/reauthenticate', 'admin.auth.reauth')
    ->name('admin.reauthenticate');
