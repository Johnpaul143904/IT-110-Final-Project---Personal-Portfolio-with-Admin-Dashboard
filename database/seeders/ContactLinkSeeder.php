<?php

namespace Database\Seeders;

use App\Models\ContactLink;
use App\Models\Profile;
use Illuminate\Database\Seeder;

class ContactLinkSeeder extends Seeder
{
    public function run(): void
    {
        $profile = Profile::find(1);

        if (!$profile) {
            return;
        }

        $contacts = [
            [
                'platform' => 'email',
                'label' => 'Email Address',
                'value' => $profile->email,
                'icon' => 'mail',
                'sort_order' => 1,
            ],
            [
                'platform' => 'facebook',
                'label' => 'Facebook',
                'value' => $profile->facebook,
                'icon' => 'facebook',
                'sort_order' => 2,
            ],
            [
                'platform' => 'phone',
                'label' => 'Phone Number',
                'value' => $profile->phone,
                'icon' => 'phone',
                'sort_order' => 3,
            ],
            [
                'platform' => 'location',
                'label' => 'Location',
                'value' => $profile->address,
                'icon' => 'map-pin',
                'sort_order' => 4,
            ],
        ];

        foreach ($contacts as $contact) {
            if (blank($contact['value'])) {
                continue;
            }

            ContactLink::firstOrCreate(
                ['platform' => $contact['platform']],
                [
                    'label' => $contact['label'],
                    'value' => $contact['value'],
                    'icon' => $contact['icon'],
                    'sort_order' => $contact['sort_order'],
                    'is_active' => true,
                ]
            );
        }
    }
}