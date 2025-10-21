<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Symfony\Contracts\Service\Attribute\Required;

class TransactionController extends Controller
{
    public function index() {
        $transactions = Transaction::with('user', 'book')->get();

        // validasi data kosong
        if ($transactions->isEmpty()) {
            return response()->json([
                "success" => true,
                "message" => "Resource data not found!"
            ], 200);
        }

        // Mengirim data ke view 'books.blade.php' dengan variabel $books
        return response()->json([
            "success" => true,
            "message" => "Get all resource",
            "data" => $transactions
            ], 200);
    }

    public function store(Request $request) {
        // 1. validator & cek validator
        $validator = Validator::make($request->all(), [
            'book_id' => 'required|exists:books,id',
            'quantity' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'data' => $validator->errors()
            ], 422);
        }
        // 2. generate order number -> unique | ORD-0003
        $uniqueCode = 'ORD-' . strtoupper(uniqid());

        // 3. ambil user yg sedang login (dengan token) & cekk login (apakah ada datta user?)
        $user = auth('api')->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unautthorized!'
            ], 401);
        }
        // 4. mencari datta buku dari request
        $book = Book::find($request->book_id);

        // 5. cek stokk buku
        if ($book->stock < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Stock barang tidak cukup!'
            ], 400);
        }

        // 6. hitung total harga = price * quantity (exmpl = 250000 * 2)
        $totalAmount = $book->price * $request->quantity;

        // 7. kurangi stokk buku (update ke data bukku) 
        $book->stock -= $request->quantity;
        $book->save();

        // 8. simppan data transaksi
        $transactions = Transaction::create([
            'order_number' => $uniqueCode,
            'customer_id' => $user->id,
            'book_id' => $request->book_id,
            'total_amount' => $totalAmount
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Transactions creatted successfully!',
            'data' => $transactions
        ], 201);
    }


    public function show(string $id)
    {
        $transactions = Transaction::with('user', 'book')->find($id);

        if (!$transactions) {
            return response()->json([
                'success' => false,
                'message' => 'Resource not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Get detail resource',
            'data' => $transactions
        ], 200);
    }



    // mengupdate database
    public function update(string $id, Request $request) {
        // 1. mencari data
        $transactions = Transaction::with('user', 'book')->find($id);

        if (!$transactions){
            return response()->json([
            'success' => false,
            'message' => 'Resource not found!'
        ], 404);
        }


        // 2. validator
        $validator = Validator::make($request->all(), [
            'book_id' => 'required|exists:books,id',
            'quantity' => 'required|integer|min:1'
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


        // // 4. harus handle image (upload and delete image)
        // if ($request->hasFile('cover_photo')) {
        //     $image = $request->file('cover_photo');
        //     $image->store('books', 'public');

        //     if ($book->cover_photo) {
        //         Storage::disk('public')->delete('books/' . $book->cover_photo);
        //     }

        //     $data['cover_photo'] = $image->hashName();
        // }


        // 5. update data baru ke database
        $transactions->update($data);

        return response()->json([
            'success' => true,
            'message'=> 'Resource update succesfully!',
            'data' => $transactions
        ], 200);

    }


    // menghapus data untukk 1 datta saja
    public function destroy(string $id) {
        $transactions = Transaction::find($id);

        if (!$transactions) {
        return response()->json([
            'success' => false,
            'message' => 'Resource not found!'
        ], 404);
    }

        // kembalikan stok buku
        $book = Book::find($transactions->book_id);
        if ($book) {
            $quantity = $transactions->total_amount / $book->price;
            $book->stock += $quantity;
            $book->save();
        }

        // // untukk menghapus storage
        // if ($book->cover_photo) {
        //     // delete form storage
        //     Storage::disk('public')->delete('books/' . $book->cover_photo);
        // }


        $transactions->forceDelete();

        return response()->json([
            'success' => true,
            'message' => 'Resource deleted successfully!'
        ], 200);
    }



}
