<?php

namespace App\Services;

use App\Models\Product;

class CostingService
{
    /**
     * Costo de ingredientes por unidad (sum(qty * unit_cost [+ merma ingrediente])).
     */
    public function ingredientsCostUsd(Product $product): float
    {
        // Asume $product con ->ingredients cargado (para performance)
        return $product->ingredients->reduce(function ($acc, $ing) {
            $qty   = (float) ($ing->pivot->qty ?? 0);
            $base  = max(1, (float) ($ing->quantity_base ?? 1));
            $unit  = (float) ($ing->cost_usd ?? 0) / $base; // costo por g/ml/u
            $waste = (float) ($ing->waste_pct ?? 0);
            return $acc + ($unit * $qty * (1 + $waste / 100));
        }, 0.0);
    }

    /**
     * Costo de producción unitario aplicando factores globales (settings).
     */
    public function productionCostUsd(Product $product): float
    {
        $cIng = $this->ingredientsCostUsd($product);

        $mermaGlobal = (float) (setting('merma_global_pct', 0) ?? 0);
        $tarifasPct  = (float) (setting('tarifas_pct', 0) ?? 0);

        $empaque = (float) (setting('empaque_unitario_usd', 0) ?? 0);
        $mano    = (float) (setting('mano_obra_unitaria_usd', 0) ?? 0);
        $energia = (float) (setting('energia_unitaria_usd', 0) ?? 0);

        $cIngAj = $cIng * (1 + $mermaGlobal / 100);
        $base   = $cIngAj + $empaque + $mano + $energia;

        return round($base * (1 + $tarifasPct / 100), 4);
    }

    /**
     * Precio sugerido a partir de margen objetivo (0–95%).
     */
    public function suggestedPrice(Product $product, float $targetMarginPct = 60.0): float
    {
        $cost = $this->productionCostUsd($product);
        $m = max(0.0, min($targetMarginPct, 95.0)) / 100.0;
        if ($m >= 0.9999) return round($cost * 10, 2);
        return round($cost / (1 - $m), 2);
    }
}
