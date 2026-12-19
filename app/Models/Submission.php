<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Submission extends Model
{
    use HasFactory;

    public const TYPE_SELL = 'sell';
    public const TYPE_CONSIGNMENT = 'consignment';
    public const TYPE_TRADE_IN = 'trade_in';
    public const TYPE_CREDIT = 'credit';

    public const STATUS_PENDING = 'pending';
    public const STATUS_CONTACTED = 'contacted';
    public const STATUS_INSPECTION = 'inspection_scheduled';
    public const STATUS_DEAL = 'deal';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'ticket_code',
        'type',
        'customer_name',
        'customer_wa',
        'customer_city',
        'target_motorcycle_id',
        'payload_json',
        'estimated_value',
        'status',
        'handled_by',
    ];

    protected function casts(): array
    {
        return [
            'payload_json' => 'array',
            'estimated_value' => 'integer',
        ];
    }

    public function targetMotorcycle(): BelongsTo
    {
        return $this->belongsTo(Motorcycle::class, 'target_motorcycle_id')->withTrashed();
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function transaction(): HasOne
    {
        return $this->hasOne(Transaction::class);
    }

    /**
     * @param  string|array<int, string>  $types
     */
    public function scopeOfType(Builder $query, string|array $types): Builder
    {
        return $query->whereIn('type', (array) $types);
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            self::TYPE_SELL => 'Jual Cash Instan',
            self::TYPE_CONSIGNMENT => 'Titip Jual (Konsinyasi)',
            self::TYPE_TRADE_IN => 'Tukar Tambah',
            self::TYPE_CREDIT => 'Pengajuan Kredit',
            default => ucfirst((string) $this->type),
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'Menunggu',
            self::STATUS_CONTACTED => 'Sudah Dihubungi',
            self::STATUS_INSPECTION => 'Jadwal Inspeksi',
            self::STATUS_DEAL => 'Deal / Selesai',
            self::STATUS_REJECTED => 'Dibatalkan',
            default => ucfirst((string) $this->status),
        };
    }
}
