<?php

namespace Database\Seeders;

use App\Models\WhatsappAdmin;
use Illuminate\Database\Seeder;

class WhatsappAdminSeeder extends Seeder
{
    public function run(): void
    {
        $admins = [
            [
                'name' => 'Wildan',
                'division' => 'Marketing & Sales Unit',
                'phone' => '628112172173',
                'is_active' => true,
                'total_clicks' => 148,
            ],
            [
                'name' => 'Mike',
                'division' => 'Marketing & Sales Unit',
                'phone' => '6287722388807',
                'is_active' => true,
                'total_clicks' => 112,
            ],
            [
                'name' => 'Echi',
                'division' => 'Marketing & Tukar Tambah',
                'phone' => '62818211921',
                'is_active' => true,
                'total_clicks' => 86,
            ],
            [
                'name' => 'Ditha',
                'division' => 'Marketing & Jual Beli',
                'phone' => '6282144800988',
                'is_active' => true,
                'total_clicks' => 64,
            ],
        ];

        foreach ($admins as $admin) {
            WhatsappAdmin::query()->updateOrCreate(
                ['phone' => $admin['phone']],
                $admin
            );
        }
    }
}
