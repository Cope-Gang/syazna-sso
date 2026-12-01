<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\DB;

/**
 * @property string $status
 * @property bool $is_super_admin
 * @property \Illuminate\Support\Carbon|null $two_factor_confirmed_at
 */
class User extends Authenticatable
{
    protected $connection = 'core';

    protected $table = 'users';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_super_admin' => 'boolean',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::addGlobalScope('active_account', function (Builder $query): void {
            $query->where('status', 'active');
        });
    }

    protected function newRelatedInstance($class)
    {
        $instance = parent::newRelatedInstance($class);

        if (str_starts_with($class, 'Bambamboole\\LaravelOidc\\Server\\')) {
            $instance->setConnection(config('database.default'));
        }

        return $instance;
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isSuperAdmin(): bool
    {
        return (bool) $this->is_super_admin;
    }

    public function requiresCentralMfa(): bool
    {
        if (config('oidc.authentication.mfa') === 'never') {
            return false;
        }

        if ($this->isSuperAdmin() || $this->two_factor_confirmed_at !== null) {
            return true;
        }

        return DB::connection('core')
            ->table('memberships')
            ->join('organizations', 'memberships.organization_id', '=', 'organizations.id')
            ->where('memberships.user_id', $this->getAuthIdentifier())
            ->where('memberships.status', 'active')
            ->whereIn('memberships.role', ['admin', 'hr'])
            ->where('organizations.status', 'active')
            ->where('organizations.require_2fa_for_admin_hr', true)
            ->exists();
    }
}
