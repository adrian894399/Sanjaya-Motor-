<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory;

    public const TYPE_SALE = 'sale';
    public const TYPE_PURCHASE = 'purchase';

    protected $fillable = [
        'invoice_number',
        'type',
        'motorcycle_id',
        'submission_id',
        'party_name',
        'party_nik',
        'party_wa',
        'party_address',
        'payment_method',
        'leasing_id',
        'dp_amount',
        'tenor_months',
        'final_price',
        'bank_account_info',
        'factory_invoice_number',
        'bpkb_number',
        'bpkb_name',
        'stnk_date',
        'notes',
        'document_checklist_json',
        'created_by',
        'transaction_date',
    ];

    protected function casts(): array
    {
        return [
            'dp_amount' => 'integer',
            'tenor_months' => 'integer',
            'final_price' => 'integer',
            'document_checklist_json' => 'array',
            'transaction_date' => 'date',
        ];
    }

    public function motorcycle(): BelongsTo
    {
        return $this->belongsTo(Motorcycle::class)->withTrashed();
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }

    public function leasing(): BelongsTo
    {
        return $this->belongsTo(Leasing::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeSales(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_SALE);
    }

    public function scopePurchases(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_PURCHASE);
    }
}
