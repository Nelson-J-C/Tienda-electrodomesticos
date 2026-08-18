<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'salary_amount' => 'decimal:2',
        ];
    }

    protected $fillable = [
        'name',
        'last_name',
        'phone',
        'username',
        'email',
        'password',
        'role',
        'salary_type',
        'salary_amount',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'email_verified_at',
    ];


    // ========================================================
    // Role Helper
    // ========================================================
    public function isSystem(): bool
    {
        return $this->role === 'system';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isSeller(): bool
    {
        return $this->role === 'seller';
    }

    // ========================================================
    // Relaciones
    // ========================================================

    // Un vendedor puede tener muchas precios sugeridos
    public function sellerPrices(): HasMany
    {
        return $this->hasMany(SellerPrice::class, 'user_id');
    }

    // Un usuario puede tener muchas ventas
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class, 'user_id');
    }

    // Un usuario puede estar en muchos grupos de nominas
    public function payrollGroups(): HasMany
    {
        return $this->hasMany(PayrollGroup::class, 'user_id');
    }

    // Un usuario puede registrar muchos dias trabajados
    public function workDays(): HasMany
    {
        return $this->hasMany(WorkDay::class, 'user_id');
    }

    // ================================================================================
    // Functions
    // ================================================================================

    // Contar usuarios registrados
    public static function countUsers(string $role): int
    {
        if ($role === 'system') {
            return self::count();
        } elseif ($role === 'admin') {
            return self::whereIn('role', ['seller', 'admin'])->count();
        }
        return 0;
    }
    // Contar usuarios activos
    public function activeUsersCount(string $role): int
    {
        if ($role === 'system') {
            return self::where('status', 1)->count();
        } elseif ($role === 'admin') {
            return self::whereIn('role', ['admin', 'seller'])->where('status', 1)->count();
        }
        return 0;
    }
    // Contar usuarios inactivos
    public function inactiveUsersCount(string $role): int
    {
        if ($role === 'system') {
            return self::where('status', 0)->count();
        } elseif ($role === 'admin') {
            return self::whereIn('role', ['admin', 'seller'])->where('status', 0)->count();
        }
        return 0;
    }


    // Contar usuarios por rol
    public function usersCountByRole(string $role): int
    {
        return User::where('role', $role)->count();
    }
}
