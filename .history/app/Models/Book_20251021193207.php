<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Book extends Model
{

    use HasFactory;
    protected $table = "books";

    protected $fillable = [
        'name', 'description', 'price', 'stock', 'cover_photo', 'genre_id', 'author_id'
    ];

    public function genre() {
        return $this->belongsTo(Genre::class, 'genre_id');
    }

    public function author() {
        return $this->belongsTo(Author::class, 'author_id');
    }

    // Properti privat $books menyimpan data contoh (dummy data) buku-buku
    // private $books = [
    //     [
    //         'title' => 'Pulang',
    //         'description' => 'Petualangan seorang pemuda yg kembali ke desa kelahirannya',
    //         'price' => 40000,
    //         'stock' => 15,
    //         'cover_photo' => 'pulang.jpg',
    //         'genre_id' => 1,
    //         'author_id' => 1
    //     ],
    //     [
    //         'title' => 'Laskar Pelangi',
    //         'description' => 'Kisah perjuangan anak-anak di Belitung untuk meraih mimpi dan pendidikan di tengah keterbatasan.',
    //         'price' => 55000,
    //         'stock' => 20,
    //         'cover_photo' => 'laskar_pelangi.jpg',
    //         'genre_id' => 2,
    //         'author_id' => 2
    //     ],
    //     [
    //         'title' => 'Dilan 1990',
    //         'description' => 'Kisah cinta remaja antara Milea dan Dilan yang penuh kenangan di masa SMA.',
    //         'price' => 50000,
    //         'stock' => 25,
    //         'cover_photo' => 'dilan_1990.jpg',
    //         'genre_id' => 3,
    //         'author_id' => 3
    //     ]
    // ];

    // Method getBooks() digunakan untuk mengembalikan seluruh data buku
    // public function getBooks() {
    //     return $this->books;
    // }
}
