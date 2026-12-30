<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ConfigController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationLogController;
use Illuminate\Support\Facades\Route;

// Auth
Route::middleware('guest')->group(function () {
    Route::get('connexion', [LoginController::class, 'create'])->name('login');
    Route::post('connexion', [LoginController::class, 'store']);
});
Route::post('deconnexion', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// Webhook Convessa (public, sans auth)
Route::post('webhook/convessa', [NotificationLogController::class, 'webhookConvessa'])
    ->name('webhook.convessa');

// API interne — appelee par les autres services pour envoyer des notifications
Route::prefix('api/interne')->group(function () {
    Route::post('notifier', [\App\Http\Controllers\Api\NotifierController::class, 'envoyer'])
        ->name('api.notifier')
        ->middleware('api.interne');
    Route::get('config/{serviceSlug}', [\App\Http\Controllers\Api\NotifierController::class, 'config'])
        ->name('api.config')
        ->middleware('api.interne');
});

// Zone protegee
Route::middleware(['auth', 'contact.acces'])->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    // Messages du formulaire contact
    Route::get('messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('messages/{message}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('messages/{message}/repondre', [MessageController::class, 'repondre'])->name('messages.repondre');

    // Journal des notifications
    Route::get('notifications', [NotificationLogController::class, 'index'])->name('notifications.index');
    Route::post('notifications/{logId}/renvoyer', [NotificationLogController::class, 'renvoyer'])->name('notifications.renvoyer');
    Route::post('notifications/{logId}/sync', [NotificationLogController::class, 'synchroniser'])->name('notifications.sync');

    // Configuration (admin uniquement)
    Route::middleware('contact.admin')->group(function () {
        Route::get('config', [ConfigController::class, 'index'])->name('config.index');
        Route::put('config/{serviceSlug}/canaux', [ConfigController::class, 'updateCanaux'])->name('config.canaux');
        Route::post('config/service', [ConfigController::class, 'ajouterService'])->name('config.service');
    });
});
