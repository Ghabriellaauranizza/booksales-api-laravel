<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Genre;
use Illuminate\Http\Request;

// menampilkan halaman genres
class GenreController extends Controller
{
    public function index() {

        // mengambil data genre dan author dari model
        $genreModel = new Genre();
        $authorModel = new Author();

        // Memanggil method getGenres() dan getAuthors untuk mendapatkan daftar buku
        $genres = $genreModel->getGenres();
        $authors = $authorModel->getAuthors();

        return view('genres', ['genres' => $genres]);
        return view('authors', ['authors' => $authors]);
    }
}
