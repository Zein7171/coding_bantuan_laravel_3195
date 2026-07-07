<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Partner;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Cetak akun Admin agar kamu bisa login normal
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('password123'),
        ]);

        // 2. Cetak data Kategori untuk form event dan homepage
        Category::create(['name' => 'Konser Musik']);
        Category::create(['name' => 'Workshop & Seminar']);
        Category::create(['name' => 'Pameran Teknologi']);

        // 3. Cetak data Partner untuk mengisi grid di homepage
        Partner::create(['name' => 'Sponsor Utama', 'logo_url' => null]);
        Partner::create(['name' => 'Media Partner', 'logo_url' => null]);
    }
}