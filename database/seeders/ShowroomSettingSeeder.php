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
            'tagline' => 'Pusat Motor Bekas Terbesar & Terpercaya di Bandung Sejak 1981',
            'address' => 'Jl. Ibu Inggit Garnasih (Ciateul) No. 147, Ciateul, Kec. Regol, Kota Bandung, Jawa Barat 40252',
            'phone_display' => '(022) 5200541',
            'email' => 'halo@sanjayamotor.com',
            'opening_hours' => 'Senin – Sabtu: 08.30 – 17.30 WIB | Minggu: 09.00 – 16.00 WIB',
            'instagram' => '@sanjayamotor.bdg',
            'maps_url' => 'https://maps.google.com/?q=Sanjaya+Motor,+Jl.+Ibu+Inggit+Garnasih+No.+147,+Bandung',
            'warranty_note' => 'Garansi mesin resmi sejak serah terima unit. Jaminan keabsahan surat BPKB, STNK, & faktur 100% asli.',
            'bank_info' => 'BCA a.n. Sanjaya Motor Bandung',
        ];

        foreach ($settings as $key => $value) {
            ShowroomSetting::setValue($key, $value);
        }
    }
}
