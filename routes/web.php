<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SoapController;
use App\Http\Controllers\TelegramController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));
Route::get('lang/{locale}', [LocaleController::class, 'switch'])->name('lang.switch');

// Integrations (no session auth)
Route::post('soap/library', [SoapController::class, 'handle'])->name('soap');
Route::post('telegram/webhook/{secret}', [TelegramController::class, 'webhook']);

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('dashboard', DashboardController::class)->middleware('can:dashboard.view')->name('dashboard');
    Route::post('profile/telegram-code', [ProfileController::class, 'telegramCode'])->name('profile.telegram-code');

    // Books: "manage" routes are registered first so /books/create is not captured by /books/{book}
    Route::middleware('can:books.manage')->group(function () {
        Route::get('books/create', [BookController::class, 'create'])->name('books.create');
        Route::post('books', [BookController::class, 'store'])->name('books.store');
        Route::get('books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
        Route::put('books/{book}', [BookController::class, 'update'])->name('books.update');
    });
    Route::middleware('can:books.view')->group(function () {
        Route::get('books', [BookController::class, 'index'])->name('books.index');
        Route::get('books/{book}', [BookController::class, 'show'])->name('books.show');
    });
    Route::delete('books/{book}', [BookController::class, 'destroy'])->middleware('can:books.delete')->name('books.destroy');

    Route::middleware('can:catalog.manage')->group(function () {
        Route::resource('authors', AuthorController::class)->except('show');
        Route::resource('categories', CategoryController::class)->except('show');
    });

    // Loans
    Route::middleware('can:loans.manage')->group(function () {
        Route::get('loans/create', [LoanController::class, 'create'])->name('loans.create');
        Route::post('loans', [LoanController::class, 'store'])->name('loans.store');
        Route::patch('loans/{loan}/return', [LoanController::class, 'returnBook'])->name('loans.return');
    });
    Route::get('loans', [LoanController::class, 'index'])->middleware('can:loans.view')->name('loans.index');

    Route::resource('users', UserController::class)->except('show')->middleware('can:users.manage');
});
