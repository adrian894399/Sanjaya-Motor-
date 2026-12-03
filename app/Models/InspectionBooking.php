<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InspectionBooking extends Model
{
    use HasFactory;

    public const SLOTS = [
        'Pagi (09:00 - 12:00)',
        'Siang (12:00 - 15:00)',
        'Sore (15:00 - 17:30)',
    ];

    protected $fillable = [
        'motorcycle_id',
        'customer_name',
        'customer_wa',
        'visit_date',
        'visit_slot',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
        ];
    }

    public function motorcycle(): BelongsTo
    {
        return $this->belongsTo(Motorcycle::class);
    }
}
