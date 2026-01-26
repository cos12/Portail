<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PpmController;
use App\Http\Controllers\PpaController;
use App\Http\Controllers\AgmController;
use App\Http\Controllers\Auth\VerifyEmailController;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('ppm', PpmController::class);
Route::resource('ppas', PpaController::class);
Route::resource('agm', AgmController::class);


require __DIR__.'/auth.php';
