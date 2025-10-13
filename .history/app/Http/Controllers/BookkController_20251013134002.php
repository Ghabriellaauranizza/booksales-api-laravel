<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;



class BookkController extends Controller
{
    public function index() {
        return view('books');
    }
}
