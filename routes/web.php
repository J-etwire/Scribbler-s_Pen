<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParaphraseController;
use App\Http\Controllers\SummariseController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\SettingsController;

Route::get('/', function () {
    return view('webpages.home');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('page.login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/signup', [AuthController::class, 'showSignup'])->name('page.signup');
Route::post('/signup', [AuthController::class, 'register']);

Route::get('/recovery', [AuthController::class, 'showRecovery'])->name('page.recovery');
Route::post('/recovery', [AuthController::class, 'sendRecoveryLink']);

Route::get('/paraphraser', [ParaphraseController::class, 'index'])->name('page.paraphrase');
Route::post('/paraphrase', [ParaphraseController::class, 'paraphrase']);

Route::get('/summariser', [SummariseController::class, 'index'])->name('page.summarise');
Route::post('/summarise', [SummariseController::class, 'summarise']);

Route::middleware(['auth'])->group(function () {
    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
    Route::get('/history/{uuid}', [HistoryController::class, 'show'])->name('history.show');
    Route::delete('/history/{uuid}', [HistoryController::class, 'delete'])->name('history.delete');
});

Route::middleware(['auth'])->group(function () {
    // Profile
    Route::get('/settings/profile', [SettingsController::class, 'profile'])->name('settings.profile');
    Route::post('/settings/profile/update', [SettingsController::class, 'updateProfile'])->name('settings.profile.update');
    // Records
    Route::get('/settings/records', [SettingsController::class, 'records'])->name('settings.records');
    Route::post('/settings/records/clear', [SettingsController::class, 'clearHistory'])->name('settings.records.clear');
    Route::get('/settings/export/download', [SettingsController::class, 'export'])->name('settings.export.download');
    // Privacy & Security
    Route::get('/settings/privacy', [SettingsController::class, 'privacy'])->name('settings.privacy');
    Route::post('/settings/password/update', [SettingsController::class, 'updatePassword'])->name('settings.password.update');
    Route::post('/settings/account/delete', [SettingsController::class, 'deleteAccount'])->name('settings.account.delete');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');