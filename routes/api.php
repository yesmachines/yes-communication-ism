<?php

use Illuminate\Support\Facades\Route;
use YesCommunication\Communication_v8\Http\Controllers\NotificationController;
use YesCommunication\Communication_v8\Http\Controllers\ThreadMessageController;

Route::middleware('web')
    ->prefix('communication')
    ->name('communication.')
    ->group(function () {
        Route::post('/threads', [ThreadMessageController::class, 'storeThread'])
            ->name('threads.store');

        Route::get('/threads/{thread}/messages', [ThreadMessageController::class, 'index'])
            ->name('threads.messages.index');

        Route::post('/threads/{thread}/messages', [ThreadMessageController::class, 'store'])
            ->name('threads.messages.store');

        Route::get('/notifications', [NotificationController::class, 'index'])
            ->name('notifications.index');

        Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])
            ->name('notifications.read');

        Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
            ->name('notifications.readAll');
    });
