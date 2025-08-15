<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Resource routes for Hospital Management System
Route::resource('patients', App\Http\Controllers\PatientController::class);
Route::resource('doctors', App\Http\Controllers\DoctorController::class);
Route::resource('appointments', App\Http\Controllers\AppointmentController::class);

// Medical records - require authentication and doctor/nurse role
Route::middleware(['auth', 'role:doctor,nurse'])->group(function () {
    Route::resource('medical_records', App\Http\Controllers\MedicalRecordController::class);
});

// Contact page routes
Route::get('contact', [App\Http\Controllers\ContactController::class, 'index'])->name('contact');
Route::post('contact', [App\Http\Controllers\ContactController::class, 'submit'])->name('contact.submit');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
