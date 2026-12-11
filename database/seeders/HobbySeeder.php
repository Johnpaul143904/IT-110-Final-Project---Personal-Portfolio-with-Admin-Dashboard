<?php

namespace Database\Seeders;

use App\Models\Hobby;
use Illuminate\Database\Seeder;

class HobbySeeder extends Seeder
{
    public function run(): void
    {
        $hobbies = [
            [
                'name' => 'Reading',
                'icon' => '/images/reading.png',
            ],
            [
                'name' => 'Writing',
                'icon' => '/images/writing.png',
            ],
            [
                'name' => 'Playing video games',
                'icon' => '/images/mobile-game.png',
            ],
            [
                'name' => 'Studying',
                'icon' => '/images/book.png',
            ],
            [
                'name' => 'Programming',
                'icon' => '/images/binary.png',
            ],
        ];

        foreach ($hobbies as $hobby) {
            Hobby::firstOrCreate(
                ['name' => $hobby['name']],
                ['icon' => $hobby['icon']]
            );
        }
    }
}