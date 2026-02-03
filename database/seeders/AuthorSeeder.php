<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Author::insert([
            ['name' => 'Alexandr Pushkin'],
            ['name' => 'Leonardo Da Vinchi'],
            ['name' => 'Linus Torwaldos'],
        ]);
    }
}
