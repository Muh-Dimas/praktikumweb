<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\MajorController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CalculatorController;


Route::get('/', function () {
    return view('welcome', ['title' => 'Home']);
});

Route::get('/register', action: [AuthController::class, 'register'])->name(name: 'auth.register');
Route::get('/login', action: [AuthController::class, 'login'])->name(name: 'auth.login');
Route::post('/register', action: [AuthController::class, 'store'])->name(name: 'auth.store');
Route::post('/login', action: [AuthController::class, 'authenticate'])->name(name: 'auth.authenticate');
Route::delete('/logout', action: [AuthController::class, 'logout'])->name(name: 'auth.logout');

Route::get('/calculator', [CalculatorController::class, 'form'])->name('calculator.index');
Route::post('/calculator', [CalculatorController::class, 'hitungForm'])->name('calculator.calculate');
Route::get('/calculator/{angka1}/{angka2}/{operasi}', [CalculatorController::class, 'hitung']);

Route::middleware('auth')->group(callback: function () {
    Route::get('/dashboard', action: [DashboardController::class, 'index'])->name(name: 'dashboard.index');
    Route::get('/profile', action: [ProfileController::class, 'index'])->name(name: 'profile.index');

    Route::prefix('students')->group(function () {
        Route::get('/', [StudentController::class, 'index'])->name('students.index');
        Route::get('/create', [StudentController::class, 'create'])->name('students.create');
        Route::post('/', [StudentController::class, 'store'])->name('students.store');
        Route::get('/{id}', [StudentController::class, 'show'])->name('students.show');
        Route::get('/{id}/edit', [StudentController::class, 'edit'])->name('students.edit');
        Route::put('/{id}', [StudentController::class, 'update'])->name('students.update');
        Route::delete('/{id}', [StudentController::class, 'destroy'])->name('students.destroy');
        Route::get('/{id}/analyze', [StudentController::class, 'analyzeCareer'])->name('students.analyze');
    });

    Route::prefix('majors')->group(function () {
        Route::get('/', [MajorController::class, 'index'])->name('majors.index');
        Route::get('/create', [MajorController::class, 'create'])->name('majors.create');
        Route::post('/', [MajorController::class, 'store'])->name('majors.store');
        Route::get('/insights', [MajorController::class, 'majorInsights'])->name('majors.insights');
        Route::get('/{id}', [MajorController::class, 'show'])->name('majors.show');
        Route::get('/{id}/edit', [MajorController::class, 'edit'])->name('majors.edit');
        Route::put('/{id}', [MajorController::class, 'update'])->name('majors.update');
        Route::delete('/{id}', [MajorController::class, 'destroy'])->name('majors.destroy');
    });

    Route::prefix('profile')->group(function () {
        Route::get('/', action: [ProfileController::class, 'index'])->name(name: 'profile.index');
    });

});