<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Post::create([
            'judul' => 'Postingan Pertama',
            'deskripsi' => 'Ini adalah data pertama yang berhasil ditarik dari database MySQL.',
        ]);

        Post::create([
            'judul' => 'Belajar Laravel',
            'deskripsi' => 'Alur MVC menghubungkan Model, Controller, dan Blade View.',
        ]);
    }
}