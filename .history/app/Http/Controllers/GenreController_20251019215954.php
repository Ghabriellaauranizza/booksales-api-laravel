<?php

namespace App\Http\Controllers;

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

        // validasi data kosong
         if ($genres->isEmpty()) {
            return response()->json([
                "success" => true,
                "message" => "No genres found!",
                "data" => []
            ], 200);
        }

        return response()->json([
            "success" => true,
            "message" => "Get all genres",
            "data" => $genres
        ], 200);
    }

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



    // fungsi untuk menampilkan detail data berdasarkkkan id dengan GET
    public function show(string $id)
    {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json([
                'success' => false,
                'message' => 'Resource not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Get detail resource',
            'data' => $genre
        ], 200);
    }


    // mengupdate database
    public function update(string $id, Request $request) {
        // 1. mencari data
        $genre
         = Genre::find($id);

        if (!$book){
            return response()->json([
            'success' => false,
            'message' => 'Resource not found!'
        ], 404);
        }


        // 2. validator
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'cover_photo' => 'nullable|image|mimes:jpeg,jpg,png|max:2046',
            'genre_id' => 'required|exists:genres,id',
            'author_id' => 'required|exists:authors,id'
        ]);


        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        // 3. siappkan data yg ingin diupdate
        $data = [
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            // 'cover_photo' => $image->hashName(), #ga digunakan karena agar pengguna bisa menggunakan data sebelumnya/ tidakk mengupdate cover foto
            'genre_id' => $request->genre_id,
            'author_id' => $request->author_id,
        ];


        // 4. harus handle image (upload and delete image)
        if ($request->hasFile('cover_photo')) {
            $image = $request->file('cover_photo');
            $image->store('books', 'public');

            if ($book->cover_photo) {
                Storage::disk('public')->delete('books/' . $book->cover_photo);
            }

            $data['cover_photo'] = $image->hashName();
        }


        // 5. update data baru ke database
        $book->update($data);

        return response()->json([
            'success' => true,
            'message'=> 'Resource update succesfully!',
            'data' => $book
        ], 200);

    }


    // menghapus data untukk 1 datta saja
    public function destroy(string $id) {
        $genre = Genre::find($id);

        if (!$genre) {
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


        $genre->forceDelete();

        return response()->json([
            'success' => true,
            'message' => 'Resource deleted successfully!'
        ], 200);
    }
        
}
