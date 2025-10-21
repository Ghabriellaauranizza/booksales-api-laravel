<?php

namespace Database\Seeders;

use App\Models\Transaction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Transaction::create([
            'order_number' => 'ORD-0001',
            'customer_id' => 7,
            'book_id' => 1,
            'total_amount' => 250000.00,
        ]);
        
        Transaction::create([
            'order_number' => 'ORD-0001',
            'customer_id' => 7,
            'book_id' => 1,
            'total_amount' => 250000.00,
        ]);
    }
}
