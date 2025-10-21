<?php

use App\Http\Controllers\Authcontroller;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookkController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\TransactionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;




Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Registrasi
Route::post('/register', [Authcontroller::class, 'register']);

// Login
Route::post('/login', [Authcontroller::class, 'login']);

// Logout
Route::post('/logout', [Authcontroller::class, 'logout'])->middleware('auth:api');

// menampilkan method index dan show gak harus login
// bookk
Route::apiResource('/books', BookkController::class)->only('index', 'show');
// genre dan author
Route::apiResource('/genres', GenreController::class)->only('index', 'show');
Route::apiResource('/authors', AuthorController::class)->only('index', 'show');
// transactions
Route::apiResource('/transactions', TransactionController::class);


// grupp middleware login
Route::middleware(['auth:api'])->group(function () {

    // transactions
    Route::apiResource('/transactions', TransactionController::class)->only(['index', 'store', 'show']);
    Route::apiResource('/transactions', TransactionController::class)->only(['update', 'destroy']);


    // ini hanya bisa diakses oleh admin
    Route::middleware(['role:admin'])->group(function () {
        Route::apiResource('/books', BookkController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('/genres', GenreController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('/authors', AuthorController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('/transactions', TransactionController::class)->only(['update', 'destroy']);
    });
});






// -------------------------HISTORY BELAJAR----------------------------------

// // Route khusus untuk user biasa (hanya role=user yang boleh akses)
// Route::get('/user/profile', [AuthController::class, 'profile'])
//     ->middleware('role:user');

// // menampilkan halaman books GET
// Route::get('/books', [BookkController ::class, 'index']);
// // menampilkan halaman books POST
// Route::post('/books', [BookkController ::class, 'store']);
// // menampilkan detail data berdasarkkkan id dengan GET
// Route::get('/book/{id}', [BookkController::class, 'show']);

// // menghapus data untukk 1 datta saja
// Route::delete('/books/{id}', [BookkController::class, 'destroy']);

// // mengupdate database (bisa menggunakan put/post)
// Route::post('/books/{id}', [BookkController::class, 'update']);

// kode route book diatas disederhanakan
// Route::apiResource('/books', BookkController::class);


// // menampilkkan halaman genres GET
// Route::get('/genres', [GenreController::class, 'index']);
// // menampilkkan halaman genres POSTT
// Route::post('/genres', [GenreController::class, 'storeGenre']);

// kode route genres diatas disederhanakan
// Route::apiResource('/genres', GenreController::class);

// // menampilkkan halaman authors POSTT
// Route::post('/authors', [GenreController::class, 'storeAuthor']);

// kode route authors diatas disederhanakan
// Route::apiResource('/authors', AuthorController::class);

