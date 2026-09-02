<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\RespondentController;
use App\Http\Controllers\Admin\AspirationController;
use App\Http\Controllers\Admin\DistrictController;
use App\Http\Controllers\Admin\VillageController;
use App\Http\Controllers\Admin\UserController;

// Public routes
Route::get('/', fn() => view('landing'));
Route::get('/kuesioner', \App\Livewire\QuestionnaireForm::class)->name('home');

// Admin Auth
Route::prefix('sijarik')->name('admin.')->group(function () {
    Route::get('/', fn() => redirect()->route('admin.dashboard'));
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Protected Admin Routes
    Route::middleware([\App\Http\Middleware\AdminMiddleware::class, \App\Http\Middleware\PreventBackHistory::class])->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('/respondents', RespondentController::class);
        Route::resource('/aspirations', AspirationController::class);
        Route::get('/wilayah', [\App\Http\Controllers\Admin\WilayahController::class, 'index'])->name('wilayah.index');
        Route::resource('/districts', DistrictController::class);
        Route::resource('/villages', VillageController::class);
        Route::resource('/users', UserController::class);
        Route::get('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'store'])->name('settings.store');
        Route::get('/password', [AdminAuthController::class, 'showChangePassword'])->name('password');
        Route::post('/password', [AdminAuthController::class, 'updatePassword'])->name('password.update');
    });
});
