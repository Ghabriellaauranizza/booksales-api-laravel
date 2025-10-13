<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    private $genres = [
        [
            'id' => 1, 
            'name' => 'Fiksi', 
            'description' => 'Cerita imajinatif yang dibuat oleh penulis.'
        ],
        [
            'id' => 2, 
            'name' => 'Non-Fiksi', 
            'description' => 'Buku yang berisi fakta, pengetahuan, atau pengalaman nyata.'
        ],
        [
            'id' => 3, 
            'name' => 'Romance', 
            'description' => 'Cerita cinta dan hubungan antar karakter.'
        ],
        

    ];
}
