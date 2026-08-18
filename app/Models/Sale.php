<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'user_id',
        'payroll_group_id',
        'store_number',
        'date_sale',
        'final_price',
        'commission',
        'points',
        'payment_method',
        'payment_split',
    ];

    // Relaciones

    // Una venta pertenece a un producto
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    // Una venta pertenece a un vendedor (usuario)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Una venta pertenece a un grupo de nominas
    public function payrollGroup(): BelongsTo
    {
        return $this->belongsTo(PayrollGroup::class, 'payroll_group_id');
    }
}
