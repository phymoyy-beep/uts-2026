<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        Portfolio::create([
            'name' => 'Muhammad Rafi Abdul Khalid',
            'title' => 'Fullstack Laravel Developer',
            'bio' => 'Saya merupakan mahasiswa Teknik Informatika yang memiliki minat pada pengembangan aplikasi web menggunakan Laravel, Livewire, Filament dan MariaDB.',
            'github' => 'https://github.com/username',
            'linkedin' => 'https://linkedin.com/in/username',
            'instagram' => 'https://instagram.com/username',
        ]);
    }
}