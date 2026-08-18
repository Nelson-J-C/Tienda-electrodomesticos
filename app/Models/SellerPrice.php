<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SellerPrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'user_id',
        'suggested_price',
    ];

    // Relaciones

    // Un precio sugerido pertenece a un producto
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    // Un precio sugerido pertenece a un vendedor (usuario)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
