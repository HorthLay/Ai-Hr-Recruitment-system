<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PipelineController;
use App\Http\Controllers\CandidatesController;
use App\Http\Controllers\AiInsights;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ResumeController;

// tab guest
// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware(['guest'])->group(function () {
    Route::get('/login',      [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
    Route::get('/auth/telegram/callback', [\App\Http\Controllers\Auth\TelegramAuthController::class, 'handleCallback'])->name('telegram.callback');
});

// Telegram bot routes — accessible regardless of auth state
Route::post('/webhook/telegram', [\App\Http\Controllers\TelegramBotController::class, 'webhook'])->name('telegram.webhook');
Route::get('/api/telegram/status/{session_id}', [\App\Http\Controllers\TelegramBotController::class, 'checkLoginStatus']);
Route::get('/login/telegram/success', function () {
    session()->flash('success', 'Successfully logged in via Telegram!');
    return view('auth.telegram_login_success'); 
})->name('telegram.success');

// Google Auth routes
Route::get('/auth/google', [\App\Http\Controllers\Auth\GoogleAuthController::class, 'redirect'])->name('auth.google');
Route::get('/auth/google/call-back', [\App\Http\Controllers\Auth\GoogleAuthController::class, 'callback'])->name('auth.google.callback');

// tab auth + active
Route::middleware(['auth','active'])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');

    Route::post('/notifications/{id}/mark-as-read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');

    Route::middleware('tab.access:reports')->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports');
    });

    Route::middleware('tab.access:users')->group(function () {
        Route::get('/users',                        [UserController::class, 'index'])->name('users');
        Route::post('/users',                       [UserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}',                  [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}',               [UserController::class, 'destroy'])->name('users.destroy');

        // Face verification — two steps
        Route::post('/users/{user}/verify-face',     [UserController::class, 'verifyFace'])->name('user.verify-face');
        Route::post('/users/{user}/register-face',   [UserController::class, 'registerFace'])->name('user.register-face');
        
        // API endpoint for FastAPI sync
        Route::post('/api/users/sync-from-fastapi', [UserController::class, 'apiUpdateFromFastApi'])->name('api.users.sync');
    });

    Route::middleware('tab.access:settings')->group(function () {
        Route::get('/settings',                 [SettingController::class, 'index'])->name('settings');
        Route::put('/settings/profile',         [SettingController::class, 'updateProfile'])->name('settings.profile');
        Route::put('/settings/password',        [SettingController::class, 'changePassword'])->name('settings.password');
        
        // Account Binding Routes
        Route::post('/settings/unbind-telegram', [SettingController::class, 'unbindTelegram'])->name('settings.unbind.telegram');
        Route::post('/settings/unbind-google',   [SettingController::class, 'unbindGoogle'])->name('settings.unbind.google');
        Route::post('/settings/telegram-bind-session', [SettingController::class, 'generateTelegramBindSession']);
        Route::get('/settings/telegram-bind-status/{session_id}', [SettingController::class, 'checkTelegramBindStatus']);

        Route::get('/settings/test-connection',  [SettingController::class, 'testConnection'])->name('settings.test-connection');
        Route::post('/settings/clear-cache',    [SettingController::class, 'clearCache'])->name('settings.clear-cache');
    });

    Route::middleware('tab.access:role-management')->group(function () {
        Route::get('/roles',             [RoleController::class, 'index'])->name('roles.index');
        Route::post('/roles',            [RoleController::class, 'store'])->name('roles.store');
        Route::put('/roles/{role}',      [RoleController::class, 'update'])->name('roles.update');
        Route::delete('/roles/{role}',   [RoleController::class, 'destroy'])->name('roles.destroy');
    });

     Route::middleware('tab.access:documents')->group(function () {
        Route::get('/documents',             [DocumentController::class, 'index'])->name('documents');
    });

    Route::middleware('tab.access:pipeline')->group(function () {
        Route::get('/pipeline', [PipelineController::class, 'index'])->name('pipeline');
    });

    Route::middleware('tab.access:candidates')->group(function () {
        Route::get('/candidates', [CandidatesController::class, 'index'])->name('candidate.index');
    });

    Route::middleware('tab.access:ai-insights')->group(function () {
        Route::get('/ai-insights', [AiInsights::class, 'index'])->name('ai-insights.index');
    });

    Route::middleware('tab.access:upload-resume')->group(function () {
        Route::get('/upload-resume', [ResumeController::class, 'index'])->name('upload-resume.index');
    });
});