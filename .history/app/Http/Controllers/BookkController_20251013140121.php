<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


// menampilkan halaman books
class BookkController extends Controller
{
    public function index() {
        new Book()
        
        return view('books');
    }
}
