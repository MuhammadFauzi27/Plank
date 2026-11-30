<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BoardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard menjadi alias/redirect ke halaman Boards
Route::get('/dashboard', function () {
    return redirect()->route('boards.index');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Board
    Route::resource('boards', BoardController::class)
        ->except(['create', 'edit']);
});

require __DIR__.'/auth.php';
