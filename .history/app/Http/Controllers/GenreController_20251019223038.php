<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

// menampilkan halaman genres
class GenreController extends Controller
{

    // GET /api/genres
    public function index() {

        // mengambil data genre dari model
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

    // POST /api/genres
    public function store(Request $request) {
        // 1. validator
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:20',
            'description' => 'required|string'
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

    // fungsi untuk menampilkan detail data berdasarkkan id dengan GET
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
        $genre = Genre::find($id);

        if (!$genre){
            return response()->json([
            'success' => false,
            'message' => 'Resource not found!'
        ], 404);
        }

        // 2. validator
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'description' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        // 3. siapkan data yg ingin diupdate
        $data = [
            'name' => $request->name,
            'description' => $request->description,
        ];

        // // 4. handle image (upload and delete image)
        // if ($request->hasFile('cover_photo')) {
        //     $image = $request->file('cover_photo');
        //     $image->store('books', 'public');

        //     if ($genre->cover_photo) {
        //         Storage::disk('public')->delete('books/' . $genre->cover_photo);
        //     }

        //     $data['cover_photo'] = $image->hashName();
        // }

        // 5. update data baru ke database
        $genre->update($data);

        return response()->json([
            'success' => true,
            'message'=> 'Resource update succesfully!',
            'data' => $genre
        ], 200);

    }

    // menghapus data untuk 1 data saja
    public function destroy(string $id) {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json([
                'success' => false,
                'message' => 'Resource not found!'
            ], 404);
        }

        // // untuk menghapus storage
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
