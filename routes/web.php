<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

// 1. Halaman Utama
Route::get('/', [BookingController::class, 'index'])->name('home');

// 2. Proses Simpan Booking
Route::post('/book', [BookingController::class, 'store'])->name('booking.store');

// 3. Cek jam yang sudah dipesan (untuk chip saat ganti tanggal)
Route::get('/booked-times', [BookingController::class, 'bookedTimes'])->name('booking.booked-times');


// 4. Dashboard Admin
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// 5. Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
