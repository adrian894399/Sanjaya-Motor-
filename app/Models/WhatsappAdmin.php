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
        'is_active',
        'total_clicks',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'total_clicks' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
