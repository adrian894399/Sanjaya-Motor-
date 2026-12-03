<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeasingTenor extends Model
{
    use HasFactory;

    protected $fillable = [
        'leasing_id',
        'tenor_months',
        'flat_interest_monthly',
        'admin_fee',
        'insurance_fee',
    ];

    protected function casts(): array
    {
        return [
            'tenor_months' => 'integer',
            'flat_interest_monthly' => 'float',
            'admin_fee' => 'integer',
            'insurance_fee' => 'integer',
        ];
    }

    public function leasing(): BelongsTo
    {
        return $this->belongsTo(Leasing::class);
    }
}
