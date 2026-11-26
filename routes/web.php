<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('start');

Route::get('/user', [App\Http\Controllers\User\UserController::class, 'index'])->name('user');



Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->middleware('guest')->name('login');
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login'])->middleware('guest')->name('login.submit');
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->middleware('guest')->name('register');
Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register'])->middleware('guest')->name('register.submit');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');



//Route::get('/dashboard', [App\Http\Controllers\Panel\DashboardController::class, 'index'])->name('dashboard')->middleware('auth', 'prevent-back-history');

Route::middleware(['auth', 'prevent-back-history'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Panel\DashboardController::class, 'index'])->name('dashboard');
    //Route::get('/perfil', [ProfileController::class, 'edit'])->name('profile.edit');
});

