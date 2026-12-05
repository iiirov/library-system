<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\LoanController;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);

    Route::get('books', [BookController::class, 'index'])->middleware('can:books.view');
    Route::get('books/{book}', [BookController::class, 'show'])->middleware('can:books.view');

    Route::get('loans', [LoanController::class, 'index'])->middleware('can:loans.view');
    Route::post('loans', [LoanController::class, 'store'])->middleware('can:loans.manage');
    Route::patch('loans/{loan}/return', [LoanController::class, 'returnLoan'])->middleware('can:loans.manage');
});
