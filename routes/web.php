<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EventController;

use App\Http\Controllers\Auth\RegisterController;

// ── Publik ──
Route::get('/', function () {
    return view('home');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ── Admin: dilindungi middleware auth ──
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [CategoryController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/category/create', [CategoryController::class, 'create'])->name('category.create');
    Route::post('/dashboard/category/store', [CategoryController::class, 'store'])->name('category.store');
    Route::get('/kategori/{category}/edit', [CategoryController::class, 'edit'])->name('category.edit');
    Route::put('/kategori/{category}', [CategoryController::class, 'update'])->name('category.update');
    Route::delete('/kategori/{category}', [CategoryController::class, 'destroy'])->name('category.destroy');

    Route::get('/katalog', [EventController::class, 'katalog'])->name('events.katalog');
    Route::get('/katalog/{event}', [EventController::class, 'show'])->name('events.show');
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/event/create', [EventController::class, 'create'])->name('event.create');
    Route::post('/event/store', [EventController::class, 'store'])->name('event.store');
    Route::get('/event/{event}/edit', [EventController::class, 'edit'])->name('event.edit');
    Route::put('/event/{event}', [EventController::class, 'update'])->name('event.update');
    Route::delete('/event/{event}', [EventController::class, 'destroy'])->name('event.destroy');
});
