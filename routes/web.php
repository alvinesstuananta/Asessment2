<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controller\UploadController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    //hapus user
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    //upload file
    Route::post('/upload', [UploadController::class, 'store'])->name('upload.store');
    Route::delete('/upload/{upload}',[UploadController::class, 'destroy'])->name('upload.destroy');
});

require __DIR__.'/auth.php';
