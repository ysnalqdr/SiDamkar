<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\FirePrototypeController;
use App\Http\Controllers\VolunteerController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.dashboard');
    }

    return redirect()->route('guest.dashboard');
})->name('home');

Route::get('/tamu', [FirePrototypeController::class, 'guestDashboard'])->name('guest.dashboard');
Route::post('/tamu/masuk', [AuthController::class, 'enterGuest'])->name('guest.enter');
Route::post('/panic', [FirePrototypeController::class, 'storePanic'])->name('fire.panic');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('auth.login');
    Route::post('/login', [AuthController::class, 'login'])->name('auth.login.submit');
    Route::get('/registrasi', [AuthController::class, 'showRegister'])->name('auth.register');
    Route::post('/registrasi', [AuthController::class, 'register'])->name('auth.register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('auth.logout');

Route::post('/tamu/keluar', [AuthController::class, 'exitGuest'])->name('guest.exit');

Route::middleware(['auth', 'user.role'])->group(function () {
    Route::get('/user', [FirePrototypeController::class, 'userDashboard'])->name('user.dashboard');
    Route::post('/laporan-kebakaran', [FirePrototypeController::class, 'storeReport'])->name('fire.report');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [FirePrototypeController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::post('/laporan-kebakaran/{incident}/status', [FirePrototypeController::class, 'updateStatus'])->name('fire.status.update');
    Route::get('/laporan-kebakaran/export-pdf', [FirePrototypeController::class, 'exportPdf'])->name('fire.report.pdf');
    Route::post('/insiden/simulasi', [FirePrototypeController::class, 'simulate'])->name('fire.simulate');
    Route::post('/relawan', [VolunteerController::class, 'store'])->name('volunteers.store');
    Route::put('/relawan/{volunteer}', [VolunteerController::class, 'update'])->name('volunteers.update');
    Route::delete('/relawan/{volunteer}', [VolunteerController::class, 'destroy'])->name('volunteers.destroy');
});
