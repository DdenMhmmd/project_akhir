<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RatingController as AdminRatingController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\UserReportController as AdminUserReportController;
use App\Http\Controllers\Admin\TypeController;
use App\Http\Controllers\Admin\UnitController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\User\RatingController as UserRatingController;
use App\Http\Controllers\User\ReportController as UserReportController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

Route::prefix('feedback')->name('user.')->group(function () {
    Route::get('/', [UserRatingController::class, 'index'])->name('rating');
    Route::post('/submit', [UserRatingController::class, 'store'])->name('rating.store');
    Route::get('/thank-you', [UserRatingController::class, 'thankYou'])->name('rating.thank-you');
    Route::get('/unit/{id}', [UserRatingController::class, 'getUnitDetails'])->name('unit.details');
    Route::get('/report-unit', [UserReportController::class, 'reportUnitForm'])->name('report.unit.form');
    Route::post('/report-unit', [UserReportController::class, 'storeUnitReport'])->name('report.unit.store');
});

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('unit', UnitController::class);
    Route::resource('type', TypeController::class);
    Route::resource('rating', AdminRatingController::class);
    Route::get('/report', [AdminUserReportController::class, 'index'])->name('report.index');
    Route::post('/dashboard/email', [DashboardController::class, 'sendEmailReport'])->name('dashboard.email');

    Route::prefix('rating')->name('rating.')->group(function () {
        Route::post('{id}/reply', [AdminRatingController::class, 'reply'])->name('reply');
        Route::post('{id}/archive', [AdminRatingController::class, 'archive'])->name('archive');
        Route::post('{id}/restore', [AdminRatingController::class, 'restore'])->name('restore');
        Route::post('{id}/helpful', [AdminRatingController::class, 'markHelpful'])->name('helpful');
    });

    Route::get('report/{id}/download', [AdminReportController::class, 'download'])->name('report.download');
    Route::post('report/{id}/regenerate', [AdminReportController::class, 'regenerate'])->name('report.regenerate');

    Route::get('/profile', [AdminProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
    Route::get('/settings', [AdminProfileController::class, 'settings'])->name('settings.index');
    Route::put('/settings', [AdminProfileController::class, 'updateSettings'])->name('settings.update');

    Route::prefix('user-reports')->name('user-reports.')->group(function () {
        Route::get('/', [AdminUserReportController::class, 'index'])->name('index');
        Route::post('{id}/reply', [AdminUserReportController::class, 'storeReply'])->name('reply');
        Route::put('{id}/reply', [AdminUserReportController::class, 'updateReply'])->name('update-reply');
        Route::delete('{id}', [AdminUserReportController::class, 'destroy'])->name('destroy');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
