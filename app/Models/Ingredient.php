<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    protected $fillable = ['name', 'unit', 'cost_usd', 'quantity_base'];

    protected $casts = [
        'cost_usd' => 'decimal:4',
        'quantity_base' => 'decimal:3',
    ];

    public function prices()
    {
        return $this->hasMany(IngredientPrice::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_ingredients')
            ->withPivot('qty')        // ⬅️ antes decía 'quantity_used'
            ->withTimestamps();
    }


    // Costo por unidad de uso (g/ml/unidad)
    public function unitCostUsd(): float
    {
        $base = (float)($this->quantity_base ?: 1);
        if ($base <= 0) $base = 1;
        return (float)$this->cost_usd / $base;
    }
}
