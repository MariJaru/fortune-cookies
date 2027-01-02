<?php

use App\Http\Controllers\FortuneCookiesController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Pages available to everyone
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/fortune-cookies', [FortuneCookiesController::class, 'index'])->name('fortune-cookies.index');

Route::view('/contact', 'contact')->name('contact');

// Pages only available to signed-in users
Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Personal pages
    Route::view('/history', 'history')->name('history');
    Route::view('/favorites', 'favorites')->name('favorites');
});

require __DIR__ . '/auth.php';

