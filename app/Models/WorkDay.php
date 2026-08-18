<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkDay extends Model
{
    use HasFactory;

    protected $fillable = [
        'payroll_group_id',
        'user_id',
        'work_date',
    ];

    // Relaciones

    // Un dia trabajado pertenece a un grupo de nominas
    public function payrollGroup(): BelongsTo
    {
        return $this->belongsTo(PayrollGroup::class, 'payroll_group_id');
    }

    // Un dia trabajado pertenece a un usuario (vendedor)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
