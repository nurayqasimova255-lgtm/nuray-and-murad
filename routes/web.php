<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AdminController;

// Ana səhifə
Route::get('/', function () {
    return redirect()->route('login');
});

// Giriş etmiş istifadəçilər üçün
Route::middleware(['auth'])->group(function () {

    // Dashboard — rola görə yönləndir
    Route::get('/dashboard', function () {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif (auth()->user()->isDoctor()) {
            return redirect()->route('doctor.dashboard');
        } else {
            return redirect()->route('patient.dashboard');
        }
    })->name('dashboard');

    // ===== PASİYENT ROUTE-LARI =====
    Route::middleware('role:patient')->prefix('patient')->name('patient.')->group(function () {
        Route::get('/dashboard', [PatientController::class, 'dashboard'])->name('dashboard');
        Route::get('/doctors', [PatientController::class, 'doctors'])->name('doctors');
        Route::get('/book/{doctor}', [PatientController::class, 'book'])->name('book');
        Route::post('/book/{doctor}', [PatientController::class, 'store'])->name('book.store');
        Route::get('/appointments', [PatientController::class, 'appointments'])->name('appointments');
        Route::delete('/appointments/{appointment}', [PatientController::class, 'cancel'])->name('appointments.cancel');
    });

    // ===== HƏKİM ROUTE-LARI =====
    Route::middleware('role:doctor')->prefix('doctor')->name('doctor.')->group(function () {
        Route::get('/dashboard', [DoctorController::class, 'dashboard'])->name('dashboard');
        Route::get('/slots', [DoctorController::class, 'slots'])->name('slots');
        Route::post('/slots', [DoctorController::class, 'storeSlot'])->name('slots.store');
        Route::delete('/slots/{slot}', [DoctorController::class, 'deleteSlot'])->name('slots.delete');
        Route::get('/appointments', [DoctorController::class, 'appointments'])->name('appointments');
        Route::post('/appointments/{appointment}/confirm', [DoctorController::class, 'confirm'])->name('appointments.confirm');
        Route::post('/appointments/{appointment}/reject', [DoctorController::class, 'reject'])->name('appointments.reject');
    });

    // ===== ADMİN ROUTE-LARI =====
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/doctors', [AdminController::class, 'doctors'])->name('doctors');
        Route::post('/doctors', [AdminController::class, 'storeDoctor'])->name('doctors.store');
        Route::delete('/doctors/{doctor}', [AdminController::class, 'deleteDoctor'])->name('doctors.delete');
        Route::get('/appointments', [AdminController::class, 'appointments'])->name('appointments');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
    });

});

require __DIR__.'/auth.php';
