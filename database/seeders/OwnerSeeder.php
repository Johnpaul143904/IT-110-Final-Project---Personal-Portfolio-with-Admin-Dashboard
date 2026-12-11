<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class OwnerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = config('portfolio.owner_email');
        $password = config('portfolio.owner_password');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)
            || strlen((string) $password) < 12) {
            throw new RuntimeException(
                'Valid owner email and password of at least 12 characters are required.'
            );
        }

        $user = User::firstOrNew([
            'email' => $email,
        ]);

        $user->name = config('portfolio.owner_name');
        $user->password = Hash::make($password);
        $user->is_owner = true;
        $user->email_verified_at = now();

        $user->save();
    }
}
