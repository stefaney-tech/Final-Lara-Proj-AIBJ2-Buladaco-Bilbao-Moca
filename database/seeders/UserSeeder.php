<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create the Admin account.
        User::updateOrCreate(
            ['email' => 'admin_latelycafe@gmail.com'],
            [
                'name' => 'Admin',
                'password' => 'Admin123@',
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        foreach ([
            ['name' => 'Staff', 'email' => 'staff_latelycafe@gmail.com'],
            ['name' => 'Anshika Khola', 'email' => 'anshika_latelycafe@gmail.com'],
            ['name' => 'Mika Reyes', 'email' => 'mika_latelycafe@gmail.com'],
        ] as $staff) {
            User::updateOrCreate(
                ['email' => $staff['email']],
                [
                    'name' => $staff['name'],
                    'password' => 'Staff123@',
                    'role' => 'staff',
                    'is_active' => true,
                ]
            );
        }
    }
}
