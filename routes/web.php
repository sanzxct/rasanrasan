<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ShareLinkController;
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

    //private
    Route::get('/message', [MessageController::class, 'index'])->name('message.index');
    Route::delete('/message/{message}', [MessageController::class, 'destroy'])->name('message.destroy');
    Route::get('/share-link', function () {
        return view('share-link');
    })->name('share.link');
});

//public
Route::get('/send/{user}', [MessageController::class, 'create'])->name('message.create');
Route::post('/send/{user}', [MessageController::class, 'store'])->name('message.store');

require __DIR__ . '/auth.php';
