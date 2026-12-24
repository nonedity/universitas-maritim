<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MaritimeCourseController as AdminMaritimeCourseController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\ShipScheduleController as AdminShipScheduleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MaritimeTrainingController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShipScheduleController;
use App\Http\Controllers\StudyProgramController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
Route::get('/study-programs', [StudyProgramController::class, 'index'])->name('study-programs.index');
Route::get('/facilities', [FacilityController::class, 'index'])->name('facilities.index');

Route::get('/news', [PostController::class, 'indexNews'])->name('news.index');
Route::get('/news/{slug}', [PostController::class, 'showNews'])->name('news.show');
Route::get('/announcements', [PostController::class, 'indexAnnouncements'])->name('announcements.index');
Route::get('/announcements/{slug}', [PostController::class, 'showAnnouncements'])->name('announcements.show');

Route::get('/trainings', [MaritimeTrainingController::class, 'index'])->name('training.index');
Route::get('/trainings/{slug}', [MaritimeTrainingController::class, 'show'])->name('training.show');

Route::get('/ship-schedules', [ShipScheduleController::class, 'index'])->name('schedules.index');

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/admin/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::post('/admin/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/dashboard')->name('home');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::middleware('role:admin,editor')->group(function () {
        Route::resource('posts', AdminPostController::class)->except(['show']);
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('maritime-courses', AdminMaritimeCourseController::class)
            ->parameters(['maritime-courses' => 'maritimeCourse'])
            ->except(['show']);
        Route::resource('ship-schedules', AdminShipScheduleController::class)
            ->parameters(['ship-schedules' => 'shipSchedule'])
            ->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);
    });
});
