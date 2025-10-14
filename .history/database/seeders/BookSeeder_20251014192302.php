<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Book ::create([
            'title' => 'Pulang',
            'description' => 'Petualangan seorang pemuda yg kembali ke desa kelahirannya',
            'price' => 40000,
            'stock' => 15,
            'cover_photo' => 'pulang.jpg',
            'genre_id' => 1,
            'author_id' => 1
        ]);

        Book::create([
            'title' => 'Laskar Pelangi',
            'description' => 'Kisah perjuangan anak-anak di Belitung untuk meraih mimpi dan pendidikan di tengah keterbatasan.',
            'price' => 55000,
            'stock' => 20,
            'cover_photo' => 'laskar_pelangi.jpg',
            'genre_id' => 2,
            'author_id' => 2
        ]);

        Book::create([
            'title' => 'Dilan 1990',
            'description' => 'Kisah cinta remaja antara Milea dan Dilan yang penuh kenangan di masa SMA.',
            'price' => 50000,
            'stock' => 25,
            'cover_photo' => 'dilan_1990.jpg',
            'genre_id' => 3,
            'author_id' => 3
        ]);

        Book::create([
            'title' => 'Sang Alkemis',
            'description' => 'Perjalanan spiritual seorang penggembala muda bernama Santiago untuk menemukan harta karun sejatinya.',
            'price' => 60000,
            'stock' => 18,
            'cover_photo' => 'sang_alkemis.jpg',
            'genre_id' => 4,
            'author_id' => 4
        ]);

        Book::create([
            'title' => 'Harry Potter and the Sorcerer\'s Stone',
            'description' => 'Petualangan pertama Harry Potter di sekolah sihir Hogwarts.',
            'price' => 75000,
            'stock' => 30,
            'cover_photo' => 'harry_potter.jpg',
            'genre_id' => 1,
            'author_id' => 5
        ]);

    }
}
