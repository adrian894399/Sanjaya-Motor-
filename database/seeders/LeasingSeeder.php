<?php

namespace Database\Seeders;

use App\Models\Leasing;
use Illuminate\Database\Seeder;

class LeasingSeeder extends Seeder
{
    public function run(): void
    {
        $partners = [
            [
                'name' => 'FIFGROUP',
                'code' => 'FIF',
                'min_dp' => 1500000,
                'description' => 'Mitra pembiayaan unggulan untuk unit Honda & multi-brand dengan proses survei cepat area Bandung Raya.',
            ],
            [
                'name' => 'ADIRA Finance',
                'code' => 'ADIRA',
                'min_dp' => 1800000,
                'description' => 'Jaringan pembiayaan nasional dengan pilihan tenor fleksibel, asuransi TLO menyeluruh, dan pembayaran mudah.',
            ],
            [
                'name' => 'WOM Finance',
                'code' => 'WOM',
                'min_dp' => 1500000,
                'description' => 'Solusi kredit DP terjangkau dengan persetujuan cepat khusus domisili Bandung, Cimahi, dan sekitarnya.',
            ],
            [
                'name' => 'OTO Finance',
                'code' => 'OTO',
                'min_dp' => 2000000,
                'description' => 'Pembiayaan motor bekas premium (sport, matic besar, Vespa) dengan bunga kompetitif untuk tenor panjang.',
            ],
        ];

        foreach ($partners as $partner) {
            Leasing::query()->updateOrCreate(
                ['code' => $partner['code']],
                [...$partner, 'is_active' => true]
            );
        }
    }
}
