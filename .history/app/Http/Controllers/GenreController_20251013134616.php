<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// menampilkan halaman gen
class GenreController extends Controller
{
    public function index() {
        return view('genres');
    }
}
