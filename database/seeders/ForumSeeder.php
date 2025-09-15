<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Tag;

class ForumSeeder extends Seeder
{
    public function run(): void
    {
        Category::insert([
            ['name' => 'Pengumuman', 'slug' => 'pengumuman', 'description' => 'Informasi resmi dari admin'],
            ['name' => 'Tanya Jawab', 'slug' => 'tanya-jawab', 'description' => 'Diskusi tanya jawab antar user'],
            ['name' => 'Sharing', 'slug' => 'sharing', 'description' => 'Tempat berbagi pengalaman'],
        ]);

        Tag::insert([
            ['name' => 'Laravel', 'slug' => 'laravel'],
            ['name' => 'React', 'slug' => 'react'],
            ['name' => 'Filament', 'slug' => 'filament'],
        ]);
    }
}
