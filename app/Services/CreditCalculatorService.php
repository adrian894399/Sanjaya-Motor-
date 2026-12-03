<?php

namespace App\Services;

use App\Models\Leasing;
use App\Models\LeasingTenor;

class CreditCalculatorService
{
    /**
     * Rumus Bunga Flat sesuai PRD:
     * Pokok = Harga Motor - DP + Biaya Admin + Asuransi
     * Angsuran/bln = (Pokok + (Pokok * Bunga_Flat_Bulanan * Tenor)) / Tenor
     *
     * @return array<string, int|float>
     */
    public function calculate(int $motorPrice, int $dpAmount, LeasingTenor $tenor): array
    {
        $effectiveDp = max(0, min($dpAmount, max(0, $motorPrice - 500000)));
        $principal = max(0, $motorPrice - $effectiveDp + $tenor->admin_fee + $tenor->insurance_fee);
        $totalInterest = $principal * $tenor->flat_interest_monthly * $tenor->tenor_months;
        $totalPayable = $principal + $totalInterest;
        $monthlyRaw = $tenor->tenor_months > 0 ? $totalPayable / $tenor->tenor_months : 0;
        $monthlyRounded = (int) (ceil($monthlyRaw / 1000) * 1000);

        return [
            'motor_price' => $motorPrice,
            'dp_amount' => $effectiveDp,
            'admin_fee' => $tenor->admin_fee,
            'insurance_fee' => $tenor->insurance_fee,
            'principal' => (int) round($principal),
            'flat_interest_monthly' => $tenor->flat_interest_monthly,
            'tenor_months' => $tenor->tenor_months,
            'monthly_installment' => $monthlyRounded,
            'total_payable' => (int) round($totalPayable),
        ];
    }

    public function resolveLowestMonthlyEstimate(int $motorPrice): ?int
    {
        $leasings = Leasing::query()->active()->with('tenors')->get();
        $lowest = null;

        foreach ($leasings as $leasing) {
            $longestTenor = $leasing->tenors->sortByDesc('tenor_months')->first();
            if (! $longestTenor) {
                continue;
            }

            $dp = max($leasing->min_dp, (int) round($motorPrice * 0.2));
            $result = $this->calculate($motorPrice, $dp, $longestTenor);

            if ($lowest === null || $result['monthly_installment'] < $lowest) {
                $lowest = $result['monthly_installment'];
            }
        }

        return $lowest;
    }
}
