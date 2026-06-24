<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    protected $fillable = [
        'item_code',
        'item_name',
        'category_id',
        'unit',
        'rack_location',
        'minimum_stock',
        'current_stock',
    ];

    protected $casts = [
        'minimum_stock' => 'integer',
        'current_stock' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function stockInDetails(): HasMany
    {
        return $this->hasMany(StockInDetail::class);
    }

    public function stockOutDetails(): HasMany
    {
        return $this->hasMany(StockOutDetail::class);
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->current_stock <= 0) {
            return 'Habis';
        }

        if ($this->current_stock <= $this->minimum_stock) {
            return 'Menipis';
        }

        return 'Aman';
    }
}

