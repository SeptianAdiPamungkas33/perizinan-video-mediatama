
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\Admin\VideoRequestController as AdminVideoRequestController;

use App\Http\Controllers\Customer\VideoRequestController as CustomerVideoRequestController;
use App\Http\Controllers\Customer\VideoPlayerController;


// ==================================================
// HALAMAN AWAL
// ==================================================

Route::get('/', function () {
    return redirect()->route('login');
});


// ==================================================
// DASHBOARD REDIRECT
// ==================================================

Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('customer.dashboard');
})->middleware('auth')->name('dashboard');


// ==================================================
// ADMIN
// ==================================================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // Customer
        Route::resource('customers', CustomerController::class)
            ->except(['show']);

        // Video
        Route::resource('videos', VideoController::class)
            ->except(['show']);

        // Daftar request
        Route::get('/requests', [
            AdminVideoRequestController::class,
            'index'
        ])->name('requests.index');

        // Detail request
        Route::get('/requests/{videoRequest}', [
            AdminVideoRequestController::class,
            'show'
        ])->name('requests.show');

        // Approve
        Route::post('/requests/{videoRequest}/approve', [
            AdminVideoRequestController::class,
            'approve'
        ])->name('requests.approve');

        // Reject
        Route::post('/requests/{videoRequest}/reject', [
            AdminVideoRequestController::class,
            'reject'
        ])->name('requests.reject');
    });


// ==================================================
// CUSTOMER
// ==================================================

Route::middleware(['auth', 'customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', function () {
            return view('customer.dashboard');
        })->name('dashboard');

        // Katalog video
        Route::get('/videos', [
            CustomerVideoRequestController::class,
            'index'
        ])->name('videos.index');

        // Request izin video
        Route::post('/videos/{video}/request', [
            CustomerVideoRequestController::class,
            'store'
        ])->name('videos.request');

        // Riwayat request
        Route::get('/my-requests', [
            CustomerVideoRequestController::class,
            'myRequests'
        ])->name('requests.index');

        // Halaman menonton
        Route::get('/videos/{video}/watch', [
            VideoPlayerController::class,
            'show'
        ])->name('videos.watch');

        // Streaming
        Route::get('/videos/{video}/stream', [
            VideoPlayerController::class,
            'stream'
        ])->name('videos.stream');
    });


// ==================================================
// PROFILE
// ==================================================

Route::middleware('auth')->group(function () {

    Route::get('/profile', [
        ProfileController::class,
        'edit'
    ])->name('profile.edit');

    Route::patch('/profile', [
        ProfileController::class,
        'update'
    ])->name('profile.update');

    Route::delete('/profile', [
        ProfileController::class,
        'destroy'
    ])->name('profile.destroy');
});


// ==================================================
// AUTHENTICATION
// ==================================================

require __DIR__ . '/auth.php';
