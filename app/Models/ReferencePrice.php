<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReferencePrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand',
        'category',
        'model_variant',
        'year',
        'min_price',
        'max_price',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'min_price' => 'integer',
            'max_price' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
