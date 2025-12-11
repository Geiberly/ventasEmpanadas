<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\DateRangeScopes;

class OrderItem extends Model
{
    use DateRangeScopes;

    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'quantity',
        'unit_price_usd',
        'unit_price_bs',
        'total_usd',
        'total_bs',
        // 🆕 Campos para snapshot financiero
        'cost_usd_at_sale',   // costo unitario de producción al momento de la venta
        'profit_snapshot',    // margen bruto opcional (puedes llenarlo después si quieres)
    ];

    protected $casts = [
        'quantity'          => 'integer',
        'unit_price_usd'    => 'float',
        'unit_price_bs'     => 'float',
        'total_usd'         => 'float',
        'total_bs'          => 'float',
        'cost_usd_at_sale'  => 'float',
        'profit_snapshot'   => 'float',
    ];

    // ============================
    // 🔗 RELACIONES
    // ============================

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // ============================
    // 📈 HELPERS
    // ============================

    /**
     * Retorna la ganancia bruta de este item (USD)
     */
    public function grossProfitUsd(): float
    {
        $cost = (float) ($this->cost_usd_at_sale ?? 0);
        return round(($this->unit_price_usd - $cost) * $this->quantity, 2);
    }

    /**
     * Retorna el margen porcentual sobre venta
     */
    public function marginPct(): float
    {
        if ($this->unit_price_usd <= 0) return 0;
        $cost = (float) ($this->cost_usd_at_sale ?? 0);
        $margin = ($this->unit_price_usd - $cost) / $this->unit_price_usd * 100;
        return round($margin, 2);
    }
}
