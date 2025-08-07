<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ClaimController;
use App\Models\Item;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);




Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $items = Item::with(['user', 'claims.user'])->latest()->get(); // Eager load relationships
        return view('dashboard', compact('items'));
    })->name('dashboard');

    Route::resource('items', ItemController::class);
    Route::resource('claims', ClaimController::class);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', function () {
    return view('welcome');
});
