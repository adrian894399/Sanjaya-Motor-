<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Motorcycle extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_READY = 'ready';
    public const STATUS_SOLD = 'sold';

    public const BRANDS = ['Honda', 'Yamaha', 'Kawasaki', 'Suzuki', 'Vespa'];
    public const STYLES = ['Matic', 'Sport', 'Off-Road/Trail', 'Bebek'];

    protected $fillable = [
        'brand',
        'model',
        'style',
        'year',
        'color',
        'mileage',
        'engine_cc',
        'plate_number',
        'frame_number',
        'engine_number',
        'tax_status',
        'price',
        'highlight_badge',
        'status',
        'description',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'mileage' => 'integer',
            'engine_cc' => 'integer',
            'price' => 'integer',
        ];
    }

    public function photos(): HasMany
    {
        return $this->hasMany(MotorcyclePhoto::class)
            ->orderByDesc('is_primary')
            ->orderBy('sort_order');
    }

    public function primaryPhoto(): HasOne
    {
        return $this->hasOne(MotorcyclePhoto::class)
            ->orderByDesc('is_primary')
            ->orderBy('sort_order');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function inspectionBookings(): HasMany
    {
        return $this->hasMany(InspectionBooking::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class, 'target_motorcycle_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function saleTransaction(): HasOne
    {
        return $this->hasOne(Transaction::class)
            ->where('type', Transaction::TYPE_SALE)
            ->latestOfMany();
    }

    public function scopeReady(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_READY);
    }

    public function scopeSold(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_SOLD);
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $brands = array_values(array_filter((array) ($filters['brands'] ?? [])));
        if ($brands === [] && ! empty($filters['brand'])) {
            $brands = [(string) $filters['brand']];
        }

        $years = array_values(array_filter((array) ($filters['years'] ?? [])));
        if ($years === [] && ! empty($filters['year'])) {
            $years = [(string) $filters['year']];
        }

        return $query
            ->when($filters['search'] ?? null, function (Builder $q, string $search): void {
                $q->where(function (Builder $inner) use ($search): void {
                    $inner->where('brand', 'like', "%{$search}%")
                        ->orWhere('model', 'like', "%{$search}%")
                        ->orWhere('plate_number', 'like', "%{$search}%")
                        ->orWhere('color', 'like', "%{$search}%");
                });
            })
            ->when($brands !== [], fn (Builder $q) => $q->whereIn('brand', $brands))
            ->when($filters['style'] ?? null, fn (Builder $q, string $style) => $q->where('style', $style))
            ->when($years !== [], function (Builder $q) use ($years): void {
                $includeOlder = in_array('older', $years, true);
                $numericYears = array_map('intval', array_filter($years, fn ($y) => $y !== 'older'));

                $q->where(function (Builder $inner) use ($includeOlder, $numericYears): void {
                    if ($numericYears !== []) {
                        $inner->whereIn('year', $numericYears);
                    }
                    if ($includeOlder) {
                        $numericYears !== []
                            ? $inner->orWhere('year', '<=', 2020)
                            : $inner->where('year', '<=', 2020);
                    }
                });
            })
            ->when($filters['price_range'] ?? null, function (Builder $q, string $range): void {
                match ($range) {
                    'under_15' => $q->where('price', '<', 15000000),
                    '15_25' => $q->whereBetween('price', [15000000, 25000000]),
                    '25_35' => $q->whereBetween('price', [25000000, 35000000]),
                    'over_35' => $q->where('price', '>', 35000000),
                    default => null,
                };
            })
            ->when($filters['min_price'] ?? null, fn (Builder $q, $min) => $q->where('price', '>=', (int) $min))
            ->when($filters['max_price'] ?? null, fn (Builder $q, $max) => $q->where('price', '<=', (int) $max))
            ->when($filters['mileage_range'] ?? null, function (Builder $q, string $km): void {
                match ($km) {
                    'under_10k' => $q->where('mileage', '>', 0)->where('mileage', '<', 10000),
                    '10k_25k' => $q->whereBetween('mileage', [10000, 25000]),
                    'over_25k' => $q->where('mileage', '>', 25000),
                    default => null,
                };
            })
            ->when(
                ($filters['status'] ?? null) && $filters['status'] !== 'all',
                fn (Builder $q) => $q->where('status', $filters['status'])
            );
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->brand} {$this->model}");
    }

    public function getPrimaryPhotoUrlAttribute(): string
    {
        $photo = $this->relationLoaded('primaryPhoto')
            ? $this->primaryPhoto
            : ($this->relationLoaded('photos') ? $this->photos->first() : $this->primaryPhoto()->first());

        return $photo ? $photo->url : asset('images/placeholder-motor.svg');
    }
}
