<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\TenantDashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ===== Halaman publik =====
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/kamar/{room}', [HomeController::class, 'show'])
    ->name('rooms.show');

Route::get('/kamar/{room}/booking', [BookingController::class, 'create'])
    ->name('bookings.create');

Route::post('/kamar/{room}/booking', [BookingController::class, 'store'])
    ->name('bookings.store');

Route::get('/cek-booking', [BookingController::class, 'checkForm'])
    ->name('booking.check');

Route::post('/cek-booking', [BookingController::class, 'checkStatus'])
    ->name('booking.check.status');

// ===== Pengaduan =====
Route::get('/pengaduan', [ComplaintController::class, 'create'])
    ->name('complaints.create');

Route::post('/pengaduan', [ComplaintController::class, 'store'])
    ->name('complaints.store');

// ===== Dashboard admin =====
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('dashboard');

// ===== Profil (wajib login) =====
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===== Panel admin (wajib login + role admin) =====
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        // Kelola kamar
        Route::resource('rooms', RoomController::class);
        Route::patch('rooms/{room}/toggle', [RoomController::class, 'toggle'])
            ->name('rooms.toggle');
        // Profil admin
        Route::get('/profile', [ProfileController::class, 'adminEdit'])
            ->name('profile.edit');

        Route::put('/profile', [ProfileController::class, 'adminUpdate'])
            ->name('profile.update');

        Route::put('/profile/password', [ProfileController::class, 'adminUpdatePassword'])
            ->name('profile.password');

        // Booking
        Route::get('/bookings', [BookingController::class, 'adminIndex'])
            ->name('bookings.index');

        Route::post('/bookings/{id}/approve', [BookingController::class, 'approve'])
            ->name('bookings.approve');

        Route::post('/bookings/{id}/reject', [BookingController::class, 'reject'])
            ->name('bookings.reject');

        // Penghuni
        Route::get('/tenants', [TenantController::class, 'index'])
            ->name('tenants.index');

        Route::get('/tenants/create/{booking}', [TenantController::class, 'create'])
            ->name('tenants.create');

        Route::post('/tenants', [TenantController::class, 'store'])
            ->name('tenants.store');

        // Pemasukan & Pengeluaran
        Route::get('/finance', [FinanceController::class, 'index'])
            ->name('finance.index');

        Route::post('/finance/expenses', [FinanceController::class, 'storeExpense'])
            ->name('finance.expenses.store');

        Route::delete('/finance/expenses/{expense}', [FinanceController::class, 'destroyExpense'])
            ->name('finance.expenses.destroy');

        // Pengaduan
        Route::get('/complaints', [ComplaintController::class, 'adminIndex'])
            ->name('complaints.index');

        Route::get('/complaints/realtime', [ComplaintController::class, 'realtimeData'])
            ->name('complaints.realtime');

        Route::patch('/complaints/{complaint}/status', [ComplaintController::class, 'updateStatus'])
            ->name('complaints.updateStatus');
    });

    Route::prefix('tenant')
        ->name('tenant.')
        ->middleware(['auth', 'tenant'])
        ->group(function () {
            Route::get('/dashboard', [TenantDashboardController::class, 'index'])
                ->name('dashboard');
        });

// Login, register, logout, dll (bawaan Laravel Breeze)
require __DIR__.'/auth.php';
