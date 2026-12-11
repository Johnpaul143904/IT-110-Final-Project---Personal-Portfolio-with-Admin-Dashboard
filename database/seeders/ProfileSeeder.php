<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Profile;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Profile::firstOrCreate(
            ['id' => 1],
            [
                'full_name' => 'John Paul M. Toyco',
                'professional_title' => 'Aspiring Web Developer',
                'introduction' => 'Welcome to my personal portfolio.',
                'profile_image' => null,
                'about_me' => 'I am an Information Technology student.',
            ]
        );
    }
}
