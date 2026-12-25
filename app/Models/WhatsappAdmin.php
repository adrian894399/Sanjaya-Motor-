<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatsappAdmin extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'division',
        'phone',
        'handles_marketing',
        'handles_trade_in',
        'is_active',
        'total_clicks',
    ];

    protected function casts(): array
    {
        return [
            'handles_marketing' => 'boolean',
            'handles_trade_in' => 'boolean',
            'is_active' => 'boolean',
            'total_clicks' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeForMarketing(Builder $query): Builder
    {
        return $query->active()->where('handles_marketing', true);
    }

    public function scopeForTradeIn(Builder $query): Builder
    {
        return $query->active()->where('handles_trade_in', true);
    }

    public function getFormattedPhoneAttribute(): string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $this->phone) ?? '';
        if (str_starts_with($digits, '62')) {
            $digits = '0' . substr($digits, 2);
        }

        $len = strlen($digits);
        if ($len === 12) {
            return substr($digits, 0, 4) . '-' . substr($digits, 4, 4) . '-' . substr($digits, 8, 4);
        }
        if ($len === 11) {
            return substr($digits, 0, 4) . '-' . substr($digits, 4, 4) . '-' . substr($digits, 8, 3);
        }
        if ($len === 10) {
            return substr($digits, 0, 4) . '-' . substr($digits, 4, 3) . '-' . substr($digits, 7, 3);
        }

        return implode('-', str_split($digits, 4));
    }
}
