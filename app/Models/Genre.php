<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    protected $table = 'genres';

    protected $fillable = ['id', 'name', 'description'];

    // private $genres = [
    //     [
    //         'id' => 1, 
    //         'name' => 'Fiksi', 
    //         'description' => 'Cerita imajinatif yang dibuat oleh penulis.'
    //     ],
    //     [
    //         'id' => 2, 
    //         'name' => 'Non-Fiksi', 
    //         'description' => 'Buku yang berisi fakta, pengetahuan, atau pengalaman nyata.'
    //     ],
    //     [
    //         'id' => 3, 
    //         'name' => 'Romance', 
    //         'description' => 'Cerita cinta dan hubungan antar karakter.'
    //     ],
    //     [
    //         'id' => 4, 
    //         'name' => 'Petualangan', 
    //         'description' => 'Cerita tentang perjalanan dan tantangan karakter utama.'
    //     ],
    //     [
    //         'id' => 5, 
    //         'name' => 'Sejarah', 
    //         'description' => 'Buku yang menceritakan peristiwa masa lalu secara kronologis.'
    //     ],
    //     [
    //         'id' => 6, 
    //         'name' => 'Fantasi', 
    //         'description' => 'Cerita yang melibatkan dunia magis atau supernatural.'
    //     ],
    //     [
    //         'id' => 7, 
    //         'name' => 'Misteri', 
    //         'description' => 'Cerita yang menekankan teka-teki atau kasus yang harus dipecahkan.'
    //     ],

    // ];
    
    // method untuk mengembalikan semua data genre
    public function getGenres() {
        return $this->genres;
    }
}
