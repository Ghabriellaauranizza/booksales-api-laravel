<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

// menampilkan halaman genres
class GenreController extends Controller
{

    // GET /api/genres
    public function index() {

        // mengambil data genre dan author dari model
        $genres = Genre::all();
        $authors = Author::all();

        // validasi data kosong
        if ($genres->isEmpty() && $authors->isEmpty()) {
            return response()->json([
                "success" => true,
                "message" => "Resource data not found!"
            ], 200);
        }

        return response()->json([
            "success" => true,
            "message" => "Get all resource",
            "data" => [
                "genres" => $genres,
                "authors" => $authors
            ]
            ], 200);
    }


    // --------------------------------GENRE-----------------------------
    // POST/api/genres
    public function storeGenre(Request $request) {
        // 1. validator
        $validator = Validator ::make($request->all(), [
            'name' => 'required|string|max:20',
            'description' => 'required|string'
        ]);

        // 2. checkk validator error
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }


        // 3. upload image

        // 4. insertt data
        $genre = Genre::create([
            'name' => $request->name,
            'description' => $request->description
        ]);

        // 5. response
        return response()->json([
            'success' => true,
            'message' => 'Resource added successfully!',
            'data' => $genre
        ], 201);
    }



    //---------------------------AUTHORS----------------------------------
    // POST/api/authors
    public function storeAuthor(Request $request) {
        // 1. validator
        $validator =  Validator ::make($request->all(), [
            'name' => 'required|string|max:100'
        ]);

        // 2. checkk validator error
         if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        // 3. upload image

        // 4. insertt data
        $author = Author::create([
            'name' => $request->name
        ]);

        // 5. response
        return response()->json([
            'success' => true,
            'message' => 'Resource added successfully!',
            'data' => $author
        ], 201);
    }
        
}
