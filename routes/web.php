<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Demo\QuotationsDemoController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'show'])->name('login');
    Route::get('/login', fn () => redirect('/'));
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => redirect()->route('demo.push-quote'))->name('dashboard');
});

Route::get('/demo/push-quote', [QuotationsDemoController::class, 'showPushQuote'])
    ->name('demo.push-quote');
Route::post('/demo/push-quote', [QuotationsDemoController::class, 'pushQuote']);

Route::get('/demo/update-final-quote', [QuotationsDemoController::class, 'showUpdateFinalQuote'])
    ->name('demo.update-final-quote');
Route::post('/demo/update-final-quote', [QuotationsDemoController::class, 'updateFinalQuote']);
