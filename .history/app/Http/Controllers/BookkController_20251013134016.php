<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


// menampilkan halaman 
class BookkController extends Controller
{
    public function index() {
        return view('books');
    }
}
