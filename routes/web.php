<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\Admin\VideoRequestController as AdminVideoRequestController;
use App\Http\Controllers\Customer\VideoRequestController;
use App\Http\Controllers\Customer\VideoPlayerController;

// Halaman awal
Route::get('/', function () {
    return redirect()->route('login');
});

// Redirect dashboard berdasarkan role
Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('customer.dashboard');
})->middleware('auth')->name('dashboard');


// ==================================================
// DASHBOARD DAN FITUR ADMIN
// ==================================================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // CRUD Customer
        Route::resource('customers', CustomerController::class)
            ->except(['show']);

        // CRUD Video
        Route::resource('videos', VideoController::class)
            ->except(['show']);

        // Daftar permintaan izin video
        Route::get('/requests', [AdminVideoRequestController::class, 'index'])
            ->name('requests.index');

        // Detail permintaan izin video
        Route::get('/requests/{videoRequest}', [AdminVideoRequestController::class, 'show'])
            ->name('requests.show');

        // Menyetujui permintaan
        Route::post('/requests/{videoRequest}/approve', [AdminVideoRequestController::class, 'approve'])
            ->name('requests.approve');

        // Menolak permintaan
        Route::post('/requests/{videoRequest}/reject', [AdminVideoRequestController::class, 'reject'])
            ->name('requests.reject');

        // Mencabut akses video yang masih aktif
        Route::post('/accesses/{access}/revoke', [AdminVideoRequestController::class, 'revoke'])
            ->name('accesses.revoke');
    });


// ==================================================
// DASHBOARD DAN FITUR CUSTOMER
// ==================================================

Route::middleware('auth')
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {

        // Dashboard Customer
        Route::get('/dashboard', function () {
            return view('customer.dashboard');
        })->name('dashboard');

        // Katalog video
        Route::get('/videos', [VideoRequestController::class, 'index'])
            ->name('videos.index');

        // Mengajukan izin video
        Route::post('/videos/{video}/request', [VideoRequestController::class, 'store'])
            ->name('videos.request');

        // Riwayat permintaan izin video
        Route::get('/my-requests', [VideoRequestController::class, 'myRequests'])
            ->name('requests.index');

        // Halaman menonton video
        Route::get('/videos/{video}/watch', [
            VideoPlayerController::class,
            'show'
        ])->name('videos.watch');

        // Streaming video
        Route::get('/videos/{video}/stream', [
            VideoPlayerController::class,
            'stream'
        ])->name('videos.stream');
    });


// ==================================================
// PROFILE ROUTES (LARAVEL BREEZE)
// ==================================================

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


// Authentication Routes
require __DIR__ . '/auth.php';
