<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $authors = Author::pluck('id')->toArray();

        foreach (range(1, 10) as $i) {
            Book::create([
                'author_id' => Arr::random($authors),
                'title' => "Book {$i}",
                'description' => "Description for book {$i}",
            ]);
        }
    }
}
