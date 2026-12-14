<?php

namespace Database\Seeders;

use App\Models\InspectionBooking;
use App\Models\Leasing;
use App\Models\Motorcycle;
use App\Models\RuleAuditLog;
use App\Models\Submission;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class SampleActivitySeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::query()->where('role', User::ROLE_OWNER)->first();
        $marketing = User::query()->where('role', User::ROLE_ADMIN)->first() ?? $owner;
        $finance = $marketing;

        $vario = Motorcycle::query()->ready()->where('brand', 'Honda')->first()
            ?? Motorcycle::query()->ready()->first();
        $nmax = Motorcycle::query()->ready()->where('brand', 'Yamaha')->first()
            ?? Motorcycle::query()->ready()->skip(1)->first();
        $soldUnits = Motorcycle::query()->sold()->take(2)->get();
        $supraSold = $soldUnits->get(0);
        $fazzioSold = $soldUnits->get(1);
        $fif = Leasing::query()->where('code', 'FIF')->first();
        $adira = Leasing::query()->where('code', 'ADIRA')->first();

        $creditSub = Submission::query()->updateOrCreate(
            ['ticket_code' => 'KR-20261128-01'],
            [
                'type' => Submission::TYPE_CREDIT,
                'customer_name' => 'Rizky Ramadhan',
                'customer_wa' => '6285722104455',
                'customer_city' => 'Antapani, Kota Bandung',
                'target_motorcycle_id' => $vario?->id,
                'payload_json' => [
                    'leasing_code' => 'FIF',
                    'leasing_name' => 'FIFGROUP',
                    'dp_amount' => 4500000,
                    'tenor_months' => 23,
                    'monthly_installment' => 1320000,
                    'occupation' => 'Karyawan Swasta',
                    'verification_method' => 'Datang ke Showroom',
                ],
                'estimated_value' => $vario?->price,
                'status' => Submission::STATUS_PENDING,
                'handled_by' => $marketing?->id,
            ]
        );

        $sellDealSub = Submission::query()->updateOrCreate(
            ['ticket_code' => 'JM-20261125-01'],
            [
                'type' => Submission::TYPE_SELL,
                'customer_name' => 'Dadan Kurniawan',
                'customer_wa' => '6281321998811',
                'customer_city' => 'Buahbatu, Kota Bandung',
                'target_motorcycle_id' => null,
                'payload_json' => [
                    'scheme' => 'Cash Instan (Jual Putus)',
                    'brand' => 'Honda',
                    'model' => 'Vario 125 CBS-ISS',
                    'year' => 2022,
                    'mileage' => 13500,
                    'plate_number' => 'D 4921 KBA',
                    'conditions' => ['minor_scratch'],
                    'min_estimate' => 15900000,
                    'max_estimate' => 17500000,
                ],
                'estimated_value' => 16700000,
                'status' => Submission::STATUS_DEAL,
                'handled_by' => $finance?->id,
            ]
        );

        Submission::query()->updateOrCreate(
            ['ticket_code' => 'TT-20261129-01'],
            [
                'type' => Submission::TYPE_TRADE_IN,
                'customer_name' => 'Siti Nurhaliza',
                'customer_wa' => '6287822334411',
                'customer_city' => 'Cimahi Tengah',
                'target_motorcycle_id' => $nmax?->id,
                'payload_json' => [
                    'old_brand' => 'Honda',
                    'old_model' => 'Beat CBS / Street',
                    'old_year' => 2021,
                    'old_mileage' => 18200,
                    'conditions' => ['tax_late'],
                    'trade_in_payment' => 'Konversi DP Kredit',
                    'estimated_diff' => 17500000,
                ],
                'estimated_value' => 12000000,
                'status' => Submission::STATUS_CONTACTED,
                'handled_by' => $marketing?->id,
            ]
        );

        if ($vario) {
            InspectionBooking::query()->updateOrCreate(
                [
                    'motorcycle_id' => $vario->id,
                    'customer_wa' => '6281910023344',
                ],
                [
                    'customer_name' => 'Fajar Nugraha',
                    'visit_date' => now()->addDays(2)->toDateString(),
                    'visit_slot' => 'Pagi (09:00 - 12:00)',
                    'notes' => 'Ingin cek fisik dan test ride singkat sekitar jam 10 pagi.',
                    'status' => 'pending',
                ]
            );
        }

        if ($supraSold) {
            Transaction::query()->updateOrCreate(
                ['invoice_number' => 'FKT-JUAL/202611/0001'],
                [
                    'type' => Transaction::TYPE_SALE,
                    'motorcycle_id' => $supraSold->id,
                    'submission_id' => null,
                    'party_name' => 'Yudi Hermawan',
                    'party_nik' => '3273121505890004',
                    'party_wa' => '6281224556677',
                    'party_address' => 'Jl. Kopo Bihbul No. 45, Kec. Margahayu, Kab. Bandung',
                    'payment_method' => 'cash',
                    'leasing_id' => null,
                    'dp_amount' => null,
                    'tenor_months' => null,
                    'final_price' => 13600000,
                    'bank_account_info' => null,
                    'document_checklist_json' => ['BPKB Asli', 'STNK Asli', 'Faktur Pembelian Asli', 'Kunci Cadangan'],
                    'created_by' => $finance?->id ?? $owner?->id,
                    'transaction_date' => now()->subDays(9)->toDateString(),
                ]
            );
        }

        if ($fazzioSold) {
            Transaction::query()->updateOrCreate(
                ['invoice_number' => 'FKT-JUAL/202611/0002'],
                [
                    'type' => Transaction::TYPE_SALE,
                    'motorcycle_id' => $fazzioSold->id,
                    'submission_id' => $creditSub->id,
                    'party_name' => 'Intan Permatasari',
                    'party_nik' => '3273225208960002',
                    'party_wa' => '6285620118899',
                    'party_address' => 'Jl. Cikutra Barat No. 19, Coblong, Kota Bandung',
                    'payment_method' => 'credit',
                    'leasing_id' => $fif?->id ?? $adira?->id,
                    'dp_amount' => 3500000,
                    'tenor_months' => 23,
                    'final_price' => 19000000,
                    'bank_account_info' => null,
                    'document_checklist_json' => ['STNK Asli', 'Kunci Cadangan', 'Salinan Faktur (BPKB di Leasing)'],
                    'created_by' => $finance?->id ?? $owner?->id,
                    'transaction_date' => now()->subDays(4)->toDateString(),
                ]
            );
        }

        Transaction::query()->updateOrCreate(
            ['invoice_number' => 'FKT-BELI/202611/0001'],
            [
                'type' => Transaction::TYPE_PURCHASE,
                'motorcycle_id' => null,
                'submission_id' => $sellDealSub->id,
                'party_name' => 'Dadan Kurniawan',
                'party_nik' => '3273140911880001',
                'party_wa' => '6281321998811',
                'party_address' => 'Jl. Margacinta No. 72, Buahbatu, Kota Bandung',
                'payment_method' => 'transfer',
                'leasing_id' => null,
                'dp_amount' => null,
                'tenor_months' => null,
                'final_price' => 16500000,
                'bank_account_info' => 'BCA 777-0451-889 a.n. Dadan Kurniawan',
                'document_checklist_json' => ['BPKB Asli', 'STNK Asli', 'Faktur Asli', 'KTP Pemilik & Kwitansi Bermeterai'],
                'created_by' => $finance?->id ?? $owner?->id,
                'transaction_date' => now()->subDays(5)->toDateString(),
            ]
        );

        if (RuleAuditLog::query()->count() === 0) {
            RuleAuditLog::query()->insert([
                [
                    'user_id' => $owner?->id,
                    'category' => 'Leasing',
                    'item_name' => 'FIFGROUP — Tenor 23 Bulan (Bunga Flat)',
                    'old_value' => '1.90% / bulan',
                    'new_value' => '1.85% / bulan',
                    'created_at' => now()->subDays(6),
                ],
                [
                    'user_id' => $finance?->id,
                    'category' => 'Harga Acuan',
                    'item_name' => 'Honda Vario 160 ABS (2023)',
                    'old_value' => 'Rp 20.000.000 – Rp 22.000.000',
                    'new_value' => 'Rp 20.500.000 – Rp 22.500.000',
                    'created_at' => now()->subDays(3),
                ],
                [
                    'user_id' => $finance?->id,
                    'category' => 'Aturan Potongan',
                    'item_name' => 'Pajak Telat (1 Tahun)',
                    'old_value' => 'Rp 450.000',
                    'new_value' => 'Rp 500.000',
                    'created_at' => now()->subDays(1),
                ],
            ]);
        }
    }
}
