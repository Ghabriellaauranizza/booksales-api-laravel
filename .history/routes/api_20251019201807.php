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


// menampilkan halaman books GET
Route::get('/books', [BookkController ::class, 'index']);
// menampilkan halaman books POST
Route::post('/books', [BookkController ::class, 'store']);
// menampilkan detail data berdasarkkkan id dengan GET
Route::get('/book/{id}', [BookkController::class, 'show']);

// menghapus data untukk 1 datta saja
Route::delete('/books/{id}', [BookkController::class, 'destroy']);

// mengupdate database (bisa menggunakan put/post)
Route::post('/books/{id}', [BookkController::class, 'update']);


// menampilkkan halaman genres GET
Route::get('/genres', [GenreController::class, 'index']);
// menampilkkan halaman genres POSTT
Route::post('/genres', [GenreController::class, 'storeGenre']);
// menampilkkan halaman authors POSTT
Route::post('/authors', [GenreController::class, 'storeAuthor']);


// menampilkan detail data berdasarkkkan id dengan GET
Route::get('/book/{id}', [BookkController::class, 'show']);

// menghapus data untukk 1 datta saja
Route::delete('/books/{id}', [BookkController::class, 'destroy']);

// mengupdate database (bisa menggunakan put/post)
Route::post('/books/{id}', [BookkController::class, 'update']);