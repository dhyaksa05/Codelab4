<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (tanpa token)
|--------------------------------------------------------------------------
*/
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

// Daftar & detail buku boleh dilihat siapa saja
Route::apiResource('books', BookController::class)->only(['index', 'show']);

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (wajib token JWT -> auth:api)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:api')->group(function () {

    // Semua user yang sudah login (user & admin)
    Route::get('auth/me', [AuthController::class, 'me']);
    Route::post('auth/logout', [AuthController::class, 'logout']);

    // Khusus admin (urutan middleware wajib: auth:api dulu, baru role)
    Route::middleware('role:admin')->group(function () {
        // Tulis data buku: store, update, destroy
        Route::apiResource('books', BookController::class)->except(['index', 'show']);

        // Data member
        Route::apiResource('members', MemberController::class)->only(['index', 'show']);

        // Peminjaman & pengembalian diproses admin (pustakawan)
        Route::post('members/{member}/borrow-book', [MemberController::class, 'borrowBook']);
        Route::patch('members/{member}/return-book/{book}', [MemberController::class, 'returnBook']);
    });
});
