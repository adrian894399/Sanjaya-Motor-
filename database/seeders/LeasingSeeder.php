<?php

namespace Database\Seeders;

use App\Models\Leasing;
use App\Models\LeasingTenor;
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
                'tenors' => [
                    ['tenor_months' => 11, 'flat_interest_monthly' => 0.0175, 'admin_fee' => 450000, 'insurance_fee' => 320000],
                    ['tenor_months' => 17, 'flat_interest_monthly' => 0.0180, 'admin_fee' => 500000, 'insurance_fee' => 420000],
                    ['tenor_months' => 23, 'flat_interest_monthly' => 0.0185, 'admin_fee' => 550000, 'insurance_fee' => 520000],
                    ['tenor_months' => 29, 'flat_interest_monthly' => 0.0190, 'admin_fee' => 600000, 'insurance_fee' => 620000],
                    ['tenor_months' => 35, 'flat_interest_monthly' => 0.0195, 'admin_fee' => 650000, 'insurance_fee' => 720000],
                ],
            ],
            [
                'name' => 'ADIRA Finance',
                'code' => 'ADIRA',
                'min_dp' => 1800000,
                'description' => 'Jaringan pembiayaan nasional dengan pilihan tenor fleksibel, asuransi TLO menyeluruh, dan pembayaran mudah.',
                'tenors' => [
                    ['tenor_months' => 11, 'flat_interest_monthly' => 0.0180, 'admin_fee' => 400000, 'insurance_fee' => 350000],
                    ['tenor_months' => 17, 'flat_interest_monthly' => 0.0185, 'admin_fee' => 450000, 'insurance_fee' => 450000],
                    ['tenor_months' => 23, 'flat_interest_monthly' => 0.0190, 'admin_fee' => 500000, 'insurance_fee' => 550000],
                    ['tenor_months' => 29, 'flat_interest_monthly' => 0.0195, 'admin_fee' => 550000, 'insurance_fee' => 650000],
                    ['tenor_months' => 35, 'flat_interest_monthly' => 0.0200, 'admin_fee' => 600000, 'insurance_fee' => 760000],
                ],
            ],
            [
                'name' => 'WOM Finance',
                'code' => 'WOM',
                'min_dp' => 1500000,
                'description' => 'Solusi kredit DP terjangkau dengan persetujuan cepat khusus domisili Bandung, Cimahi, dan sekitarnya.',
                'tenors' => [
                    ['tenor_months' => 11, 'flat_interest_monthly' => 0.0185, 'admin_fee' => 375000, 'insurance_fee' => 310000],
                    ['tenor_months' => 17, 'flat_interest_monthly' => 0.0190, 'admin_fee' => 425000, 'insurance_fee' => 410000],
                    ['tenor_months' => 23, 'flat_interest_monthly' => 0.0195, 'admin_fee' => 475000, 'insurance_fee' => 510000],
                    ['tenor_months' => 29, 'flat_interest_monthly' => 0.0200, 'admin_fee' => 525000, 'insurance_fee' => 610000],
                    ['tenor_months' => 35, 'flat_interest_monthly' => 0.0205, 'admin_fee' => 575000, 'insurance_fee' => 710000],
                ],
            ],
            [
                'name' => 'OTO Finance',
                'code' => 'OTO',
                'min_dp' => 2000000,
                'description' => 'Pembiayaan motor bekas premium (sport, matic besar, Vespa) dengan bunga kompetitif untuk tenor panjang.',
                'tenors' => [
                    ['tenor_months' => 11, 'flat_interest_monthly' => 0.0170, 'admin_fee' => 500000, 'insurance_fee' => 380000],
                    ['tenor_months' => 17, 'flat_interest_monthly' => 0.0175, 'admin_fee' => 550000, 'insurance_fee' => 480000],
                    ['tenor_months' => 23, 'flat_interest_monthly' => 0.0180, 'admin_fee' => 600000, 'insurance_fee' => 580000],
                    ['tenor_months' => 29, 'flat_interest_monthly' => 0.0185, 'admin_fee' => 650000, 'insurance_fee' => 680000],
                    ['tenor_months' => 35, 'flat_interest_monthly' => 0.0190, 'admin_fee' => 700000, 'insurance_fee' => 790000],
                ],
            ],
        ];

        foreach ($partners as $partner) {
            $tenors = $partner['tenors'];
            unset($partner['tenors']);

            $leasing = Leasing::query()->updateOrCreate(
                ['code' => $partner['code']],
                [...$partner, 'is_active' => true]
            );

            foreach ($tenors as $tenor) {
                LeasingTenor::query()->updateOrCreate(
                    [
                        'leasing_id' => $leasing->id,
                        'tenor_months' => $tenor['tenor_months'],
                    ],
                    $tenor
                );
            }
        }
    }
}
