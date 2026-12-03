<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'H. Hendra Sanjaya',
                'email' => 'owner@sanjayamotor.id',
                'phone' => '6281220010128',
                'role' => User::ROLE_OWNER,
                'is_active' => true,
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'admin@sanjayamotor.id',
                'phone' => '6281220020128',
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
            ],
        ];

        foreach ($users as $data) {
            User::query()->updateOrCreate(
                ['email' => $data['email']],
                [
                    ...$data,
                    'password' => Hash::make('password123'),
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
