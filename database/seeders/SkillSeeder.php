<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Skill;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $skills = [
            [
                'name' => 'HTML',
                'icon' => '/images/HTML.png',
            ],
            [
                'name' => 'CSS',
                'icon' => '/images/CSS.png',
            ],
            [
                'name' => 'JavaScript',
                'icon' => '/images/SCRIPT.png',
            ],
            [
                'name' => 'Java',
                'icon' => '/images/JAVA.png',
            ],
            [
                'name' => 'C',
                'icon' => '/images/C.png',
            ],
            [
                'name' => 'Python',
                'icon' => '/images/python.png',
            ],
        ];

        foreach ($skills as $skill) {
            Skill::firstOrCreate(
                ['name' => $skill['name']],
                ['icon' => $skill['icon']]
            );
        }
    }
}
