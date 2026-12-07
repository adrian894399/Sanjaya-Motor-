<?php

namespace App\Services;

use App\Models\Leasing;
use App\Models\LeasingRule;
use App\Models\LeasingTenor;

class CreditCalculatorService
{
    /**
     * Hitung skema kredit dari model LeasingRule (Master Leasing dinamis).
     *
     * @return array<string, int|float|bool>
     */
    public function calculateForRule(int $motorPrice, int $dpAmount, LeasingRule $rule, int $tenorMonths, float $flatInterestPercent): array
    {
        $minDp = $this->resolveMinDpAmount($motorPrice, (float) $rule->min_dp_persen);
        $maxDp = max($minDp, max(0, $motorPrice - 500000));
        $effectiveDp = max($minDp, min($dpAmount, $maxDp));

        $adminFee = (int) $rule->biaya_admin;
        $insuranceFee = (int) round($motorPrice * ((float) $rule->asuransi_persen / 100));
        $provisiFee = (int) round(max(0, $motorPrice - $effectiveDp) * ((float) $rule->provisi_persen / 100));

        if ($rule->biaya_masuk_tdp) {
            $totalDp = $effectiveDp + $adminFee + $insuranceFee + $provisiFee;
            $principal = max(0, $motorPrice - $effectiveDp);
        } else {
            $totalDp = $effectiveDp;
            $principal = max(0, $motorPrice - $effectiveDp + $adminFee + $insuranceFee + $provisiFee);
        }

        $monthlyRate = $flatInterestPercent / 100;
        $totalInterest = $principal * $monthlyRate * $tenorMonths;
        $totalPayable = $principal + $totalInterest;
        $monthlyRaw = $tenorMonths > 0 ? $totalPayable / $tenorMonths : 0;
        $monthlyRounded = (int) (ceil($monthlyRaw / 1000) * 1000);

        return [
            'motor_price' => $motorPrice,
            'min_dp_amount' => $minDp,
            'dp_amount' => $effectiveDp,
            'total_dp' => $totalDp,
            'admin_fee' => $adminFee,
            'insurance_fee' => $insuranceFee,
            'provisi_fee' => $provisiFee,
            'biaya_masuk_tdp' => (bool) $rule->biaya_masuk_tdp,
            'principal' => (int) round($principal),
            'flat_interest_monthly' => $monthlyRate,
            'flat_interest_percent' => $flatInterestPercent,
            'tenor_months' => $tenorMonths,
            'monthly_installment' => $monthlyRounded,
            'total_payable' => (int) round($totalPayable),
        ];
    }

    public function resolveMinDpAmount(int $motorPrice, float $minDpPercent): int
    {
        $raw = (int) (round(($motorPrice * ($minDpPercent / 100)) / 100000) * 100000);
        $ceiling = max(500000, $motorPrice - 1000000);

        return max(500000, min($raw, $ceiling));
    }

    /**
     * Rumus Bunga Flat kompatibel untuk model LeasingTenor lama.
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
        $rules = LeasingRule::query()->active()->get();
        $lowest = null;

        if ($rules->isNotEmpty()) {
            foreach ($rules as $rule) {
                $tenors = $rule->sortedTenors();
                if ($tenors === []) {
                    continue;
                }

                $longest = end($tenors);
                $minDp = $this->resolveMinDpAmount($motorPrice, (float) $rule->min_dp_persen);
                $defaultDp = max($minDp, (int) (round(($motorPrice * 0.2) / 100000) * 100000));
                $result = $this->calculateForRule(
                    $motorPrice,
                    $defaultDp,
                    $rule,
                    (int) $longest['tenor'],
                    (float) $longest['bunga']
                );

                if ($lowest === null || $result['monthly_installment'] < $lowest) {
                    $lowest = (int) $result['monthly_installment'];
                }
            }

            return $lowest;
        }

        $leasings = Leasing::query()->active()->with('tenors')->get();

        foreach ($leasings as $leasing) {
            $longestTenor = $leasing->tenors->sortByDesc('tenor_months')->first();
            if (! $longestTenor) {
                continue;
            }

            $dp = max($leasing->min_dp, (int) round($motorPrice * 0.2));
            $result = $this->calculate($motorPrice, $dp, $longestTenor);

            if ($lowest === null || $result['monthly_installment'] < $lowest) {
                $lowest = (int) $result['monthly_installment'];
            }
        }

        return $lowest;
    }
}
