<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AuthorController extends Controller
{
    // GET /api/authors
    public function index() {
        $authors = Author::all();

        if ($authors->isEmpty()) {
            return response()->json([
                'success' => true,
                'message' => 'Resource data not found!'
            ], 200);
        }

        return response()->json([
            'success' => true,
            'message' => 'Get all resource',
            'data' => $authors
        ], 200);
    }
    
    // POST /api/authors
    public function store(Request $request) {
        // 1. validator
        $validator =  Validator::make($request->all(), [
            'name' => 'required|string|max:100'
        ]);

        // 2. check validator error
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        // 3. upload image (kosong, sesuai struktur lama)

        // 4. insert data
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


    // fungsi untuk menampilkan detail data berdasarkkkan id dengan GET
    public function show(string $id)
    {
        $author = Author::find($id);

        if (!$author) {
            return response()->json([
                'success' => false,
                'message' => 'Resource not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Get detail resource',
            'data' => $author
        ], 200);
    }


    

    // menghapus data untukk 1 datta saja
    public function destroy(string $id) {
        $author = Author::find($id);

        if (!$author) {
        return response()->json([
            'success' => false,
            'message' => 'Resource not found!'
        ], 404);
    }

        // // untukk menghapus storage
        // if ($genre->cover_photo) {
        //     // delete form storage
        //     Storage::disk('public')->delete('books/' . $book->cover_photo);
        // }


        $author->forceDelete();

        return response()->json([
            'success' => true,
            'message' => 'Resource deleted successfully!'
        ], 200);
    }
}
