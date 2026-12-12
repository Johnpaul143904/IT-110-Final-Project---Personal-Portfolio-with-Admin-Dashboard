<?php

namespace Database\Seeders;

use App\Models\Experience;
use Illuminate\Database\Seeder;

class ExperienceSeeder extends Seeder
{
    public function run(): void
    {
        $experiences = [
            [
                'year' => '2024 – Present',
                'title' => 'BS Information Technology',
                'institution' => 'Caraga State University',
                'details' => "Currently pursuing a bachelor's degree in IT.",
            ],
            [
                'year' => '2023 – 2024',
                'title' => 'Senior High School',
                'institution' => 'Maguinda National High School',
                'details' => 'Completed senior high school education.',
            ],
            [
                'year' => '2018 – 2023',
                'title' => 'Junior High School',
                'institution' => 'Maguinda National High School',
                'details' => 'Completed junior high school education.',
            ],
            [
                'year' => '2026',
                'title' => 'Web Development Projects',
                'institution' => 'Academic Projects',
                'details' => 'Practiced HTML, CSS, JavaScript, and API integration.',
            ],
        ];

        foreach ($experiences as $experience) {
            Experience::firstOrCreate(
                [
                    'year' => $experience['year'],
                    'title' => $experience['title'],
                    'institution' => $experience['institution'],
                ],
                [
                    'details' => $experience['details'],
                ]
            );
        }
    }
}