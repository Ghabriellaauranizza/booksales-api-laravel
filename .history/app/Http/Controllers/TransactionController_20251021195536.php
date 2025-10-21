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

    

}
