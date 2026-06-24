<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    protected $fillable = ['name', 'address', 'pic', 'phone', 'email'];

    public function stockIns(): HasMany
    {
        return $this->hasMany(StockIn::class);
    }
}

