<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HabitController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;

Route::get('/', [SiteController::class, 'index'])->name('site.index');

Route::get('/login', [LoginController::class, 'index'])->name('site.login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('auth.login');

Route::get('/register', [RegisterController::class, 'index'])->name('site.register');
Route::post('/register', [RegisterController::class, 'registerNewUser'])->name('auth.register');


Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('auth.logout');

    // Habits routes //
    Route::resource('/dashboard/habits', HabitController::class)->except(['']);
    // Route::get('/dashboard/habits', [SiteController::class, 'dashboard'])->name('site.dashboard');
    // Route::get('/dashboard/habits/create', [HabitController::class, 'create'])->name('habits.create');
    // Route::post('/dashboard/habits', [HabitController::class, 'store'])->name('habits.store');
    // Route::get('/dashboard/habits/{habit}/edit', [HabitController::class, 'edit'])->name('habits.edit');
    // Route::put('/dashboard/habits/{habit}', [HabitController::class, 'update'])->name('habits.update');
    // Route::delete('/dashboard/habits/{habit}', [HabitController::class, 'destroy'])->name('habits.destroy');
    Route::post('/dashboard/habits/{habit}/toggle', [HabitController::class, 'toggle'])->name('habits.toggle');

});

