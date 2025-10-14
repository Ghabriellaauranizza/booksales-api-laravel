<?php

namespace Database\Seeders;

use App\Models\Author;
use Faker\Guesser\Name;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Author::create([
            'name' => 'Andrea Hirata'
        ]);

        Author::create([
            'name' => 'Tere Liye'
        ]);

        Author::create([
            'name' => 'Dewi Lestari'
        ]);

        Author::create([
            'name' => 'Paulo Coelho'
        ]);

        Author::create([
            'name' => 'J.K. Rowling'
        ]);

        Author::create([
            'name' => 'Andrea Hirata'
        ]);
    }
}
