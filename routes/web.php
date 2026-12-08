<?php

use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('assignments', AssignmentController::class);
    Route::patch('assignments/{assignment}/toggle', [AssignmentController::class, 'toggle'])->name('assignments.toggle');

    // Lampiran (privat, hanya pemilik)
    Route::get('assignments/{assignment}/dokumen', [AssignmentController::class, 'document'])->name('assignments.document');
    Route::get('assignments/{assignment}/foto/{index}', [AssignmentController::class, 'image'])
        ->whereNumber('index')
        ->name('assignments.image');

    // Akun saya
    Route::get('akun', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('akun', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('akun/password', [ProfileController::class, 'password'])->name('profile.password');
});