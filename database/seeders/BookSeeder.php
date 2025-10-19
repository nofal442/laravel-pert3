<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book; // ← WAJIB agar Laravel tahu modelnya

class BookSeeder extends Seeder
{
    public function run(): void
    {
        Book::create(['title' => 'Harry Potter', 'author_id' => 1, 'summary' => 'Petualangan penyihir muda', 'published_at' => '1997-06-26']);
        Book::create(['title' => '1984', 'author_id' => 2, 'summary' => 'Distopia totaliter', 'published_at' => '1949-06-08']);
        Book::create(['title' => 'Murder on the Orient Express', 'author_id' => 3, 'summary' => 'Kasus pembunuhan di kereta', 'published_at' => '1934-01-01']);
        Book::create(['title' => 'It', 'author_id' => 4, 'summary' => 'Teror badut misterius', 'published_at' => '1986-09-15']);
        Book::create(['title' => 'Pride and Prejudice', 'author_id' => 5, 'summary' => 'Romansa dan kritik sosial', 'published_at' => '1813-01-28']);
    }
}