<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Genre::create([
        //     'name' => 'Fiksi',
        //     'description' => 'Cerita imajinatif yang dibuat oleh penulis.'
        // ]);

        // Genre::create([
        //     'name' => 'Non-Fiksi',
        //     'description' => 'Buku yang berisi fakta, pengetahuan, atau pengalaman nyata.'
        // ]);

        // Genre::create([
        //     'name' => 'Romance',
        //     'description' => 'Cerita cinta dan hubungan antar karakter.'
        // ]);

        // Genre::create([
        //     'name' => 'Petualangan',
        //     'description' => 'Cerita tentang perjalanan dan tantangan karakter utama.'
        // ]);



        $this->call([
            GenreSeeder::class,
        ])
        ;
    }
}
