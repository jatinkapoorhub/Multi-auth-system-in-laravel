<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrationController;

Route::post('registerForm', [RegistrationController::class, 'registerForm'])->name('form.store');
Route::middleware('checklogout')->group(function () {
    Route::get('login', [RegistrationController::class, 'loginpage'])->name('login');
    Route::post('login', [RegistrationController::class, 'login'])->name('form.login');
    Route::get('/', [RegistrationController::class, 'index']);
    
});

Route::middleware('checkLogin')->group(function () {
    Route::post('multiple-user', [RegistrationController::class, 'multiple_user'])->name(name: 'multiple-user');
    Route::get('dashboard', [RegistrationController::class, 'dashboard']);
    Route::get('update', [RegistrationController::class, 'update'])->name('updaterole');
    Route::get('delete/{id}', [RegistrationController::class, 'delete'])->name('delete');
    Route::get('logout', [RegistrationController::class, 'logout'])->name('logout');
    Route::put('users/{id}', [RegistrationController::class, 'updaterole'])->name('users.update');
});