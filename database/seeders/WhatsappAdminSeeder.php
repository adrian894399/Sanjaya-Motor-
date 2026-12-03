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
                'name' => 'Kang Dedi Pratama',
                'division' => 'Sales Unit',
                'phone' => '6281220110128',
                'is_active' => true,
                'total_clicks' => 148,
            ],
            [
                'name' => 'Teh Nisa Amelia',
                'division' => 'Admin Kredit',
                'phone' => '6281220120128',
                'is_active' => true,
                'total_clicks' => 112,
            ],
            [
                'name' => 'Kang Asep Ridwan',
                'division' => 'Tim Penilai',
                'phone' => '6281220130128',
                'is_active' => true,
                'total_clicks' => 86,
            ],
            [
                'name' => 'Teh Sinta Dewi',
                'division' => 'Sales Unit & Tukar Tambah',
                'phone' => '6281220140128',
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
