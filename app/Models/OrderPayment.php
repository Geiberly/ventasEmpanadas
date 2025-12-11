<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderPayment extends Model
{
    public const METHODS = [
        'bs'          => ['label' => 'Bs (Transferencia)', 'currency' => 'VES'],
        'pago_movil'  => ['label' => 'Pago Móvil', 'currency' => 'VES'],
        'debito'      => ['label' => 'Débito', 'currency' => 'VES'],
        'bs_efectivo' => ['label' => 'Bs en efectivo', 'currency' => 'VES'],
        'usd'         => ['label' => 'USD en efectivo', 'currency' => 'USD'],
        'zelle'       => ['label' => 'Zelle', 'currency' => 'USD'],
        'credit'      => ['label' => 'Venta a Crédito', 'currency' => 'USD'], // <-- AÑADIR ESTA LÍNEA
    ];

    // ... el resto de tu modelo sin cambios ...
    protected $fillable = [
        'order_id',
        'method',
        'amount_usd',
        'amount_bs',
        'reference',
    ];

    protected $casts = [
        'amount_usd' => 'float',
        'amount_bs'  => 'float',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function getMethodLabelAttribute(): string
    {
        return static::METHODS[$this->method]['label'] ?? $this->method;
    }

    public function getCurrencyAttribute(): string
    {
        return static::METHODS[$this->method]['currency'] ?? '';
    }
}

