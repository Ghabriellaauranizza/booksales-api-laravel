<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

// menampilkan halaman books
class BookkController extends Controller
{
    /**
     * Method index()
     * 
     * Fungsi: Menampilkan halaman daftar buku.
     * Langkah-langkah:
     * 1. Membuat objek dari model Book.
     * 2. Mengambil data buku menggunakan method getBooks().
     * 3. Mengirim data buku ke view 'books' agar dapat ditampilkan.
     */

    // GET /api/books
    public function index() {
        // Membuat instance dari model Book
        // $data = new Book();

        // Memanggil method getBooks() untuk mendapatkan daftar buku
        // $books = $data->getBooks();


        $books = Book::all();

        // validasi data kosong
        if ($books->isEmpty()) {
            return response()->json([
                "success" => true,
                "message" => "Resource data not found!"
            ], 200);
        }

        // Mengirim data ke view 'books.blade.php' dengan variabel $books
        return response()->json([
            "success" => true,
            "message" => "Get all resource",
            "data" => $books
            ], 200);

    }



    
    // POST /api/books
    public function store(Request $request) {
        // 1. validator
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'cover_photo' => 'required|image|mimes:jpeg,jpg,png|max:2046',
            'genre_id' => 'required|exists:genres,id',
            'author_id' => 'required|exists:authors,id'
        ]);


        // 2. checkkk validator eror
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }


        // 3. upload image
        $image = $request->file('cover_photo');
        $image->store('books', 'public');



        // 4. insert data
        $book = Book::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'cover_photo' => $image->hashName(),
            'genre_id' => $request->genre_id,
            'author_id' => $request->author_id,


        ]);




        // 5. menampilkan pesan eror - response
        return response()->json([
            'success' => true,
            'message'=> 'Resource added succesfully!',
            'data' => $book
        ], 201);
    }


    // fungsi untuk menampilkan detail data berdasarkkkan id dengan GET
    public function show(string $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Resource not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Get detail resource',
            'data' => $book
        ], 200);
    }

    // mengupdate database
    public function update(string $id, Request $request) {
        // 1. mencari data
        $book = Book::find($id);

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
        $book = Book::find($id);

        if (!$book) {
        return response()->json([
            'success' => false,
            'message' => 'Resource not found!'
        ], 404);
    }

        // untukk menghapus storage
        if ($book->cover_photo) {
            // delete form storage
            Storage::disk('public')->delete('books/' . $book->cover_photo);
        }


        $book->forceDelete();

        return response()->json([
            'success' => true,
            'message' => 'Resource deleted successfully!'
        ], 200);
    }


    
}
