<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        Skill::insert([
            [
                'name' => 'Laravel',
                'percentage' => 90,
            ],
            [
                'name' => 'Livewire',
                'percentage' => 85,
            ],
            [
                'name' => 'Filament',
                'percentage' => 85,
            ],
            [
                'name' => 'MariaDB',
                'percentage' => 80,
            ],
            [
                'name' => 'Docker',
                'percentage' => 75,
            ],
        ]);
    }
}