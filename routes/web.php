<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\ItemController;

// ==========================================
// NABILA — Homepage & Auth (Login / Sign Up)
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/signup', [AuthController::class, 'showSignup'])->name('signup');
Route::post('/signup', [AuthController::class, 'signup']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ==========================================
// AMEL — Catalog & Filter / Search
// ==========================================
Route::get('/catalog', function () {
    return view('catalog');
})->name('catalog');
// Nanti ganti yang di atas jadi:
// Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog');


// ==========================================
// NAT — Item Detail & Claim Verification
// ==========================================
Route::get('/item-detail', function () {
    return view('item-detail');
})->name('items.detail.static');
// Nanti aktifin route dinamis ini:
// Route::get('/items/{item}', [ClaimController::class, 'show'])->name('items.show');
// Route::post('/items/{item}/claim', [ClaimController::class, 'store'])->name('claims.store');


// ==========================================
// AGNES — Report Form, CRUD & How It Works
// ==========================================
Route::get('/how-it-works', function () {
    return view('how-it-works');
})->name('how-it-works');

Route::middleware('auth')->group(function () {
    Route::get('/report', [ItemController::class, 'create'])->name('items.create');
    Route::post('/report', [ItemController::class, 'store'])->name('items.store');
    Route::get('/my-reports', [ItemController::class, 'index'])->name('items.manage');
    Route::get('/items/{item}/edit', [ItemController::class, 'edit'])->name('items.edit');
    Route::put('/items/{item}', [ItemController::class, 'update'])->name('items.update');
    Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');
    Route::patch('/items/{item}/resolve', [ItemController::class, 'resolve'])->name('items.resolve');
});
// Nanti aktifin route dinamis ini:
// Route::get('/report', [ItemController::class, 'create'])->name('items.create');
// Route::post('/report', [ItemController::class, 'store'])->name('items.store');
// Route::get('/items/{item}/edit', [ItemController::class, 'edit'])->name('items.edit');
// Route::put('/items/{item}', [ItemController::class, 'update'])->name('items.update');
// Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');
// Route::patch('/items/{item}/resolve', [ItemController::class, 'resolve'])->name('items.resolve');