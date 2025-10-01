<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\AnggotaController;

// Landing Page
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Auth Routes
Route::get('/login/{role}', [LandingController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/register', [LandingController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'checkrole:admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/books', [AdminController::class, 'books'])->name('books');
    Route::post('/books', [AdminController::class, 'storeBook'])->name('books.store');
    Route::put('/books/{book}', [AdminController::class, 'updateBook'])->name('books.update');
    Route::delete('/books/{book}', [AdminController::class, 'destroyBook'])->name('books.destroy');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    Route::get('/logs', [AdminController::class, 'logs'])->name('logs');
    Route::delete('/logs/clear', [AdminController::class, 'clearLogs'])->name('logs.clear');
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::put('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
    Route::post('/settings/cache/clear', [AdminController::class, 'clearCache'])->name('settings.cache.clear');
    Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
    Route::put('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [AdminController::class, 'updatePassword'])->name('profile.password');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
});

// Petugas Routes
Route::prefix('petugas')->name('petugas.')->middleware(['auth', 'checkrole:petugas'])->group(function () {
    Route::get('/dashboard', [PetugasController::class, 'dashboard'])->name('dashboard');
    Route::get('/borrowing', [PetugasController::class, 'borrowing'])->name('borrowing');
    Route::post('/borrowing', [PetugasController::class, 'processBorrowing'])->name('borrowing.process');
    Route::get('/returning', [PetugasController::class, 'returning'])->name('returning');
    Route::put('/returning/{borrowing}', [PetugasController::class, 'processReturn'])->name('returning.process');
    Route::get('/announcements', [PetugasController::class, 'announcements'])->name('announcements');
    Route::post('/announcements', [PetugasController::class, 'storeAnnouncement'])->name('announcements.store');
    Route::get('/member-status', [PetugasController::class, 'memberStatus'])->name('member.status');
});

// Anggota Routes
Route::prefix('anggota')->name('anggota.')->middleware(['auth', 'checkrole:anggota'])->group(function () {
    Route::get('/dashboard', [AnggotaController::class, 'dashboard'])->name('dashboard');
    Route::get('/catalog', [AnggotaController::class, 'catalog'])->name('catalog');
    Route::post('/borrow', [AnggotaController::class, 'requestBorrow'])->name('borrow');
    Route::get('/history', [AnggotaController::class, 'history'])->name('history');
    Route::put('/extend/{borrowing}', [AnggotaController::class, 'requestExtension'])->name('extend');
    Route::get('/membership', [AnggotaController::class, 'membership'])->name('membership');
});
