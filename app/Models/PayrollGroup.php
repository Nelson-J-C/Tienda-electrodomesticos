<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PayrollGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        'period_description',
        'start_date',
        'end_date',
    ];

    // Relaciones

    // Un grupo de nominas puede tener muchas ventas
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class, 'payroll_group_id');
    }

    // Un grupo de nominas puede tener muchos dias trabajados
    public function workDays(): HasMany
    {
        return $this->hasMany(WorkDay::class, 'payroll_group_id');
    }
}
