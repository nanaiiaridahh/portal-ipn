<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\CommodityController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicPortalController;
use Illuminate\Support\Facades\Route;

// Public Portal Routes
Route::get('/', [PublicPortalController::class, 'home'])->name('home');
Route::get('/program-studi', [PublicPortalController::class, 'studyPrograms'])->name('public.study-programs.index');
Route::get('/program-studi/{slug}', [PublicPortalController::class, 'studyProgramShow'])->name('public.study-programs.show');
Route::get('/fasilitas', [PublicPortalController::class, 'facilities'])->name('public.facilities.index');
Route::get('/berita', [PublicPortalController::class, 'news'])->name('public.news.index');
Route::get('/berita/{slug}', [PublicPortalController::class, 'newsShow'])->name('public.news.show');
Route::get('/pengumuman', [PublicPortalController::class, 'announcements'])->name('public.announcements.index');
Route::get('/pengumuman/{slug}', [PublicPortalController::class, 'announcementShow'])->name('public.announcements.show');

// Special Module: Katalog Komoditas Kebun Percobaan
Route::get('/komoditas', [PublicPortalController::class, 'commodities'])->name('public.commodities.index');
Route::get('/komoditas/{slug}', [PublicPortalController::class, 'commodityShow'])->name('public.commodities.show');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Admin Panel Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,editor'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('commodities', CommodityController::class)->except(['show']);
    Route::resource('news', NewsController::class)->except(['show']);
    Route::resource('announcements', AnnouncementController::class)->except(['show']);

    Route::middleware('role:admin')->group(function () {
        Route::resource('study-programs', StudyProgramController::class)->except(['show']);
        Route::resource('facilities', FacilityController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);
    });
});
