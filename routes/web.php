<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\User\BookViewController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ================= ADMIN =================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('books', BookController::class);

    Route::resource('users', UserController::class)->except(['show']);
    Route::put('/users/{user}/reset-password', [UserController::class, 'resetPassword'])
        ->name('users.reset-password');

    Route::get('/transactions', [TransactionController::class, 'index'])
        ->name('transactions.index');

    Route::put('/transactions/{transaction}/return', [TransactionController::class, 'returnBook'])
        ->name('transactions.return');
});

// ================= USER =================
Route::middleware(['auth', 'user.role'])->prefix('user')->name('user.')->group(function () {

    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

    Route::post('/borrow/{book}', [UserDashboardController::class, 'borrow'])->name('borrow');

    Route::put('/return/{transaction}', [UserDashboardController::class, 'returnBook'])->name('return');

    Route::put('/profile', [UserDashboardController::class, 'updateProfile'])->name('profile.update');

    Route::put('/password', [UserDashboardController::class, 'updatePassword'])->name('password.update');

    // ✅ TAMBAHAN (Book View)
    Route::get('/books/{book}', [BookViewController::class, 'show'])->name('books.show');

    Route::get('/books/{book}/read', [BookViewController::class, 'read'])->name('books.read');
});