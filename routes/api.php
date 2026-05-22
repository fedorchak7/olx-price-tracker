<?php

declare(strict_types=1);

use App\Http\Controllers\Api\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::post('/subscriptions', SubscriptionController::class)
    ->middleware('throttle:10,1');
