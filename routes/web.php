<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BoardController;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('boards.index')
        : view('welcome');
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

    // Board (index = daftar card, show = halaman board by id)
    Route::resource('boards', BoardController::class)
        ->except(['create', 'edit']);

    // Anggota Tim
    Route::get('/members', [MemberController::class, 'index'])
        ->name('members.index');
});

require __DIR__.'/auth.php';
