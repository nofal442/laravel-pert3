<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Genre::create([
            'name' => 'action',
            'description' => 'genre yang menekan pada aksi,pertempuran dan kecepatan',
        ]);

        Genre::create([
            'name' => 'romance',
            'description' => 'Genre yang menekan pada hubungan romantis',
        ]);

        Genre::create([
            'name' => 'fantasi',
            'description' => 'Genre yang menekan pada hubungan fantasi',
        ]);
    }
}
