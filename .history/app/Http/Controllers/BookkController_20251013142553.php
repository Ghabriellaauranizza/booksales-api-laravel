<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;


// menampilkan halaman books
class BookkController extends Controller
{
    
    public function index() {
        $data = new Book();
        $books = $data->getBooks();

        
         return view('books', ['books' => $books]);
    }
}
