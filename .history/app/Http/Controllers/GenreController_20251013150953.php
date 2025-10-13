<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;

// menampilkan halaman genres
class GenreController extends Controller
{
    public function index() {

        // mengambil data genre dan author dari model
        $dataGenres = new Genre;
        $dataGenres

        // Memanggil method getGenres() dan getAuthors untuk mendapatkan daftar buku
        $dataGenres = $data->getGenres();

        return view('genres', ['genres' => $genres]);
    }
}
