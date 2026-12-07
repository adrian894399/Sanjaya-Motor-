<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeasingRuleLog extends Model
{
    use HasFactory;

    public const ACTION_CREATED = 'created';

    public const ACTION_UPDATED = 'updated';

    public const ACTION_STATUS_CHANGED = 'status_changed';

    public const ACTION_DELETED = 'deleted';

    protected $table = 'leasing_rule_logs';

    protected $fillable = [
        'user_id',
        'leasing_rule_id',
        'nama_leasing_snapshot',
        'aksi',
        'keterangan_perubahan',
        'data_lama',
        'data_baru',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'data_lama' => 'array',
        'data_baru' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function leasingRule(): BelongsTo
    {
        return $this->belongsTo(LeasingRule::class, 'leasing_rule_id');
    }

    public function actionLabel(): string
    {
        return match ($this->aksi) {
            self::ACTION_CREATED => 'Tambah Mitra',
            self::ACTION_UPDATED => 'Perbarui Aturan',
            self::ACTION_STATUS_CHANGED => 'Ubah Status',
            self::ACTION_DELETED => 'Hapus Mitra',
            default => ucfirst(str_replace('_', ' ', (string) $this->aksi)),
        };
    }

    public function actionBadgeClass(): string
    {
        return match ($this->aksi) {
            self::ACTION_CREATED => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
            self::ACTION_UPDATED => 'bg-[#EFF6FF] text-[#1E3A8A] border border-blue-200',
            self::ACTION_STATUS_CHANGED => 'bg-[#FEF9C3] text-[#713F12] border border-amber-200',
            self::ACTION_DELETED => 'bg-red-50 text-red-700 border border-red-200',
            default => 'bg-slate-100 text-slate-700 border border-slate-200',
        };
    }
}
