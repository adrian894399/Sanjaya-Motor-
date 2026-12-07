<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_OWNER = 'owner';

    public const ROLE_ADMIN = 'admin';

    public const ROLE_FINANCE = 'finance';

    public const ROLE_MARKETING = 'marketing';

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isOwner(): bool
    {
        return $this->role === self::ROLE_OWNER;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * @param  string|array<int, string>  $roles
     */
    public function hasRole(string|array $roles): bool
    {
        return in_array($this->role, (array) $roles, true);
    }

    public function canManageLeasing(): bool
    {
        return in_array($this->role, [self::ROLE_OWNER, self::ROLE_FINANCE, self::ROLE_ADMIN], true);
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_OWNER => 'Owner (Super Admin)',
            self::ROLE_ADMIN => 'Admin Showroom',
            self::ROLE_FINANCE => 'Finance',
            self::ROLE_MARKETING => 'Marketing',
            default => ucfirst((string) $this->role),
        };
    }

    public function createdMotorcycles(): HasMany
    {
        return $this->hasMany(Motorcycle::class, 'created_by');
    }

    public function updatedMotorcycles(): HasMany
    {
        return $this->hasMany(Motorcycle::class, 'updated_by');
    }

    public function handledSubmissions(): HasMany
    {
        return $this->hasMany(Submission::class, 'handled_by');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'created_by');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(RuleAuditLog::class, 'user_id');
    }

    public function leasingRuleLogs(): HasMany
    {
        return $this->hasMany(LeasingRuleLog::class, 'user_id');
    }
}
