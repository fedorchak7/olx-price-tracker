<?php

declare(strict_types=1);

use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SubscriptionController::class, 'create'])->name('home');

Route::post('/subscribe', [SubscriptionController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('subscriptions.store');

Route::get('/subscriptions/confirm/{token}', [SubscriptionController::class, 'confirm'])
    ->name('subscriptions.confirm');
