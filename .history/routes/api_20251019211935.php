<?php

use App\Http\Controllers\BookkController;
use App\Http\Controllers\GenreController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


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
Route::apiResource('/books', BookkController::class);


// // menampilkkan halaman genres GET
// Route::get('/genres', [GenreController::class, 'index']);
// // menampilkkan halaman genres POSTT
// Route::post('/genres', [GenreController::class, 'storeGenre']);

// kode route genres diatas disederhanakan
Route::prefix('genres')->group(function () {
    Route::get('/', [GenreController::class, 'index']);
    Route::post('/', [GenreController::class, 'storeGenre']);
    Route::get('/{id}', [GenreController::class, 'showGenre']);
    Route::put('/{id}', [GenreController::class, 'updateGenre']);
    Route::delete('/{id}', [GenreController::class, 'destroyGenre']);
});

// // menampilkkan halaman authors POSTT
// Route::post('/authors', [GenreController::class, 'storeAuthor']);

// kode route authors diatas disederhanakan
Route::prefix('authors')->group(function () {
    Route::post('/', [GenreController::class, 'storeAuthor']);
    Route::get('/{id}', [GenreController::class, 'showAuthor']);
    Route::put('/{id}', [GenreController::class, 'updateAuthor']);
    Route::delete('/{id}', [GenreController::class, 'destroyAuthor']);
});

