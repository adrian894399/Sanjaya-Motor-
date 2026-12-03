<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PriceDeductionRule extends Model
{
    use HasFactory;

    public const TYPE_FIXED = 'fixed';
    public const TYPE_PERCENTAGE = 'percentage';

    protected $fillable = [
        'rule_key',
        'label',
        'deduction_type',
        'value',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'float',
        ];
    }

    public function calculateDeduction(int $baseAmount): int
    {
        if ($this->deduction_type === self::TYPE_PERCENTAGE) {
            return (int) round($baseAmount * ($this->value / 100));
        }

        return (int) round($this->value);
    }
}
