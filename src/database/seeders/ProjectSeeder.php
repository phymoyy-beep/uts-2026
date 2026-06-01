<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        Project::create([
            'title' => 'Sistem Inventory Galon',
            'slug' => Str::slug('Sistem Inventory galon'),
            'tech_stack' => 'Laravel, Filament V3, MariaDB',
            'status' => 'development',
            'description' => 'Aplikasi manajemen inventory galon yang digunakan untuk mengelola stok galon masuk dan keluar, monitoring persediaan, serta pencatatan transaksi secara terstruktur.',
        ]);

        Project::create([
            'title' => 'Portfolio Website',
            'slug' => Str::slug('Portfolio Website'),
            'tech_stack' => 'Laravel, Filament V3, MariaDB',
            'status' => 'completed',
            'description' => 'Website portofolio pribadi untuk menampilkan project-project yang telah dikerjakan.',
        ]);
    }
}