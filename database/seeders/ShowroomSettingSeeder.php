<?php

namespace Database\Seeders;

use App\Models\ShowroomSetting;
use Illuminate\Database\Seeder;

class ShowroomSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'showroom_name' => 'SANJAYA MOTOR',
            'tagline' => 'Pusat Motor Bekas Terlengkap & Terpercaya di Bandung',
            'address' => 'Jl. Otto Iskandardinata (Otista) No. 128, Kota Bandung, Jawa Barat 40242',
            'phone_display' => '(022) 420-8128 / 0812-2001-0128',
            'email' => 'halo@sanjayamotor.id',
            'opening_hours' => 'Senin – Sabtu: 08.30 – 17.30 WIB | Minggu: 09.00 – 16.00 WIB',
            'instagram' => '@sanjayamotor.bdg',
            'maps_url' => 'https://maps.google.com/?q=Jl.+Otto+Iskandardinata+No.+128+Bandung',
            'warranty_note' => 'Garansi mesin 30 hari / 1.000 km sejak serah terima unit. Jaminan keabsahan surat BPKB & STNK 100% asli.',
            'bank_info' => 'BCA a.n. Sanjaya Motor Bandung — 282-0918-128',
        ];

        foreach ($settings as $key => $value) {
            ShowroomSetting::setValue($key, $value);
        }
    }
}
