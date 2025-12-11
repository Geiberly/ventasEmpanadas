<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'sku',
        'price_usd',
        'stock',
        'active',
        'unlimited_stock',
        'category_id',
    ];

    protected $casts = [
        'active' => 'boolean',
        'unlimited_stock' => 'boolean',
        'price_usd' => 'decimal:6',
        'stock' => 'integer',
        'category_id' => 'integer',
    ];

    // =====================================================
    // 🔗 RELACIONES
    // =====================================================

    public function category()
    {
        return $this->belongsTo('App\Models\ProductCategory', 'category_id');
    }

    /**
     * Ingredientes que componen este producto.
     * El pivot usa la columna 'qty' (cantidad usada por unidad de producto).
     */
    public function ingredients()
    {
        return $this->belongsToMany(\App\Models\Ingredient::class, 'product_ingredients')
            ->withPivot('qty')->withTimestamps();
    }

    public function ingredientsCostUsd(): float
    {
        $svc = app(\App\Services\CostingService::class);
        if (!$this->relationLoaded('ingredients')) $this->load('ingredients');
        return $svc->ingredientsCostUsd($this);
    }

    public function productionCostUsd(): float
    {
        $svc = app(\App\Services\CostingService::class);
        if (!$this->relationLoaded('ingredients')) $this->load('ingredients');
        return $svc->productionCostUsd($this);
    }

    public function suggestedPrice(float $targetMarginPct = 60.0): float
    {
        $svc = app(\App\Services\CostingService::class);
        if (!$this->relationLoaded('ingredients')) $this->load('ingredients');
        return $svc->suggestedPrice($this, $targetMarginPct);
    }

    /**
     * Precio en bolívares calculado a partir de price_usd y la tasa actual.
     */
    public function priceBs(): float
    {
        $rate = \App\Models\Setting::usdRate();
        return round(((float) $this->price_usd) * (float) $rate, 2);
    }
}
