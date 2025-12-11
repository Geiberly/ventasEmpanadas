<?php

namespace App\Observers;

use App\Models\OrderItem;
use App\Models\Product;
use App\Services\CostingService;

class OrderItemObserver
{
    public function creating(OrderItem $item): void
    {
        if (is_null($item->cost_usd_at_sale)) {
            if ($item->product_id) {
                $product = Product::with('ingredients')->find($item->product_id);
                if ($product) {
                    $item->cost_usd_at_sale = app(CostingService::class)->productionCostUsd($product);
                }
            }
        }
    }
}
