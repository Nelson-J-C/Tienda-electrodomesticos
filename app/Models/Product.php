<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'category_id',
        'image_url',
        'type',
        'price_wholesale',
        'price_base',
        'stock',
    ];

    // Relaciones

    // Un producto pertenece a una categoria
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    // Un producto puede tener muchos precios sugeridos
    public function sellerPrices(): HasMany
    {
        return $this->hasMany(SellerPrice::class, 'product_id');
    }

    // Un producto puede aparecer en muchas ventas
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class, 'product_id');
    }
}
