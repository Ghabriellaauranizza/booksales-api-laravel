<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    protected $table = 'authors';

    protected $fillable = ['id', 'name'];
    
    // private $author = [
    //     ['id' => 1, 'name' => 'Andrea Hirata'],
    //     ['id' => 2, 'name' => 'Tere Liye'],
    //     ['id' => 3, 'name' => 'Dewi Lestari'],
    //     ['id' => 4, 'name' => 'Paulo Coelho'],
    //     ['id' => 5, 'name' => 'J.K. Rowling'],
    // ];

    public function getAuthors() {
        return $this->author;
    }
}
