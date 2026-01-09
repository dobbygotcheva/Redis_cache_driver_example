<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'sku',
        'stock',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
    ];

    /**
     * Get the cache key for this product
     */
    public function getCacheKey(): string
    {
        return "product:{$this->id}";
    }

    /**
     * Get the cache key for product list
     */
    public static function getListCacheKey(): string
    {
        return 'products:list';
    }
}

