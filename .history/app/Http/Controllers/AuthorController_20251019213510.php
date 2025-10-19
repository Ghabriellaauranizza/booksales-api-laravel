<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AuthorController extends Controller
{
    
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
