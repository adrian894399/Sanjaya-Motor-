<?php

namespace Database\Seeders;

use App\Models\PriceDeductionRule;
use App\Models\ReferencePrice;
use Illuminate\Database\Seeder;

class ReferencePriceSeeder extends Seeder
{
    public function run(): void
    {
        $rules = [
            ['rule_key' => 'tax_late', 'label' => 'Pajak Telat (1 Tahun)', 'deduction_type' => 'fixed', 'value' => 500000],
            ['rule_key' => 'tax_dead', 'label' => 'Pajak Mati (> 2 Tahun)', 'deduction_type' => 'fixed', 'value' => 1250000],
            ['rule_key' => 'minor_scratch', 'label' => 'Body Baret Wajar / Lecet Pemakaian', 'deduction_type' => 'percentage', 'value' => 3.50],
            ['rule_key' => 'needs_service', 'label' => 'Perlu Servis Rutin / Ban Tipis', 'deduction_type' => 'fixed', 'value' => 650000],
        ];

        foreach ($rules as $rule) {
            PriceDeductionRule::query()->updateOrCreate(
                ['rule_key' => $rule['rule_key']],
                $rule
            );
        }

        $prices = [
            ['Honda', 'Matic', 'Beat CBS / Street', 2021, 11800000, 13000000],
            ['Honda', 'Matic', 'Beat CBS / Street', 2022, 12800000, 14200000],
            ['Honda', 'Matic', 'Beat Deluxe Smart Key', 2023, 14000000, 15500000],
            ['Honda', 'Matic', 'Scoopy Prestige / Stylish', 2022, 15800000, 17300000],
            ['Honda', 'Matic', 'Scoopy Prestige / Stylish', 2023, 17000000, 18500000],
            ['Honda', 'Matic', 'Vario 125 CBS-ISS', 2022, 16500000, 18200000],
            ['Honda', 'Matic', 'Vario 160 ABS', 2023, 20500000, 22500000],
            ['Honda', 'Matic', 'PCX 160 CBS / ABS', 2023, 25500000, 28000000],
            ['Honda', 'Off-Road/Trail', 'CRF150L', 2022, 24500000, 27000000],
            ['Honda', 'Bebek', 'Supra X 125 FI', 2021, 11500000, 13000000],
            ['Yamaha', 'Matic', 'Mio M3 125', 2021, 9500000, 10800000],
            ['Yamaha', 'Matic', 'Fazzio Hybrid Lux', 2023, 16200000, 17800000],
            ['Yamaha', 'Matic', 'NMAX 155 Connected', 2022, 23000000, 25000000],
            ['Yamaha', 'Matic', 'NMAX 155 Connected ABS', 2023, 25500000, 27800000],
            ['Yamaha', 'Matic', 'Aerox 155 CyberCity', 2023, 21500000, 23500000],
            ['Yamaha', 'Sport', 'R15 Connected V4', 2022, 26000000, 29000000],
            ['Yamaha', 'Off-Road/Trail', 'WR155R', 2022, 26500000, 29000000],
            ['Kawasaki', 'Off-Road/Trail', 'KLX 150 BF SE', 2022, 23500000, 26000000],
            ['Kawasaki', 'Sport', 'Ninja 250 SL / FI', 2021, 35000000, 41000000],
            ['Suzuki', 'Bebek', 'Satria F150 FI', 2022, 16500000, 18500000],
            ['Suzuki', 'Matic', 'Address FI / Nex II', 2021, 9800000, 11200000],
            ['Vespa', 'Matic', 'Primavera 150 i-get', 2022, 36500000, 40500000],
            ['Vespa', 'Matic', 'Sprint S 150 i-get ABS', 2023, 42000000, 46000000],
        ];

        foreach ($prices as [$brand, $category, $variant, $year, $min, $max]) {
            ReferencePrice::query()->updateOrCreate(
                [
                    'brand' => $brand,
                    'model_variant' => $variant,
                    'year' => $year,
                ],
                [
                    'category' => $category,
                    'min_price' => $min,
                    'max_price' => $max,
                    'is_active' => true,
                ]
            );
        }
    }
}
