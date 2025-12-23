<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\KendaraanController;
use App\Http\Controllers\Customer\BookingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KelolaAntrianController;
use App\Http\Controllers\Admin\CetakController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\MekanikController;
use Illuminate\Support\Facades\Route;

// Welcome page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Auth routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Customer routes
Route::prefix('customer')->middleware('customer.auth')->group(function () {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('customer.dashboard');

    // Kendaraan routes
    Route::get('/kendaraan', [KendaraanController::class, 'index'])->name('customer.kendaraan.index');
    Route::post('/kendaraan', [KendaraanController::class, 'store'])->name('customer.kendaraan.store');
    Route::delete('/kendaraan/{no_police}', [KendaraanController::class, 'destroy'])->name('customer.kendaraan.destroy');

    // Booking routes
    Route::get('/booking/{no_police}', [BookingController::class, 'index'])->name('customer.booking');
    Route::post('/booking/{no_police}', [BookingController::class, 'store'])->name('customer.booking.store');
    Route::delete('/booking/{id_urut}', [BookingController::class, 'destroy'])->name('customer.booking.destroy');
    Route::post('/booking/{id_urut}/upload-bukti', [BookingController::class, 'uploadBuktiPembayaran'])->name('customer.booking.upload-bukti');
    Route::get('/nota/{id_urut}', [BookingController::class, 'cetakNota'])->name('customer.nota');
});

// Admin routes
Route::prefix('admin')->middleware('pegawai.auth')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    // Kelola Antrian routes
    Route::get('/kelola-antrian', [KelolaAntrianController::class, 'index'])->name('admin.kelola-antrian');
    Route::post('/kelola-antrian/process', [KelolaAntrianController::class, 'process'])->name('admin.antrian.process');
    Route::post('/kelola-antrian/waiting', [KelolaAntrianController::class, 'waiting'])->name('admin.antrian.waiting');
    Route::post('/kelola-antrian/finish', [KelolaAntrianController::class, 'finish'])->name('admin.antrian.finish');
    Route::post('/kelola-antrian/complete-payment', [KelolaAntrianController::class, 'completePayment'])->name('admin.antrian.complete-payment');

    // Cetak routes
    Route::get('/cetak/{id_urut}', [CetakController::class, 'invoice'])->name('admin.cetak');

    // Service CRUD routes
    Route::get('/services', [ServiceController::class, 'index'])->name('admin.services.index');
    Route::get('/services/create', [ServiceController::class, 'create'])->name('admin.services.create');
    Route::post('/services', [ServiceController::class, 'store'])->name('admin.services.store');
    Route::get('/services/{id}/edit', [ServiceController::class, 'edit'])->name('admin.services.edit');
    Route::put('/services/{id}', [ServiceController::class, 'update'])->name('admin.services.update');
    Route::delete('/services/{id}', [ServiceController::class, 'destroy'])->name('admin.services.destroy');

    // Mekanik CRUD routes
    Route::get('/mekanik', [MekanikController::class, 'index'])->name('admin.mekanik.index');
    Route::get('/mekanik/create', [MekanikController::class, 'create'])->name('admin.mekanik.create');
    Route::post('/mekanik', [MekanikController::class, 'store'])->name('admin.mekanik.store');
    Route::get('/mekanik/{id}/edit', [MekanikController::class, 'edit'])->name('admin.mekanik.edit');
    Route::put('/mekanik/{id}', [MekanikController::class, 'update'])->name('admin.mekanik.update');
    Route::delete('/mekanik/{id}', [MekanikController::class, 'destroy'])->name('admin.mekanik.destroy');
    Route::post('/mekanik/{id}/toggle-status', [MekanikController::class, 'toggleStatus'])->name('admin.mekanik.toggle-status');
});

