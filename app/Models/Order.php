<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = [
        'number',
        'user_id',
        'cashier_session_id',
        'customer_name',
        'customer_document',
        'customer_phone',
        'customer_address',
        'customer_email',
        'rate',
        'total_usd',
        'total_bs',
        'notes',
        'is_credit',
        'due_date',
        'credit_paid_at',
        'credit_paid_by',
        'credit_paid_note',

        // (antiguos)
        'change_usd',
        'change_bs',

        // (ya los estabas usando)
        'change_credit_usd',
        'change_credit_bs',
        'change_option',

        // ⬇️⬇️⬇️ NUEVOS (los que faltaban)
        'change_return_usd',
        'change_return_bs',
        'change_return_usd_method',
        'change_return_bs_method',
    ];


    protected $casts = [
        'rate' => 'float',
        'total_usd' => 'float',
        'total_bs' => 'float',
        'is_credit' => 'boolean',
        'due_date' => 'date',
        'credit_paid_at' => 'datetime',

        // (antiguos)
        'change_usd' => 'float',
        'change_bs' => 'float',

        // (ya estaban)
        'change_credit_usd' => 'float',
        'change_credit_bs' => 'float',

        // ⬇️⬇️⬇️ NUEVOS
        'change_return_usd' => 'float',
        'change_return_bs'  => 'float',
        // los métodos son strings, no hace falta cast explícito
    ];


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(OrderPayment::class);
    }

    public function cashierSession(): BelongsTo
    {
        return $this->belongsTo(CashierSession::class);
    }

    public function creditCloser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'credit_paid_by');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', now()->toDateString());
    }

    public function scopeCredits($query)
    {
        return $query->where('is_credit', true);
    }

    public function scopePendingCredits($query)
    {
        return $query->scopeCredits()->whereNull('credit_paid_at');
    }

    public function getTotalUsdFormattedAttribute(): string
    {
        return number_format($this->total_usd, 2);
    }

    public function getTotalBsFormattedAttribute(): string
    {
        return number_format($this->total_bs, 2);
    }

    public function getPaidUsdAttribute(): float
    {
        return round($this->payments->sum('amount_usd'), 2);
    }

    public function getPaidBsAttribute(): float
    {
        return round($this->payments->sum('amount_bs'), 2);
    }

    public function getBalanceUsdAttribute(): float
    {
        return round($this->total_usd - $this->paid_usd, 2);
    }

    public function getBalanceBsAttribute(): float
    {
        return round($this->total_bs - $this->paid_bs, 2);
    }

    public function getIsCreditPendingAttribute(): bool
    {
        return $this->is_credit && $this->credit_paid_at === null;
    }

    public function getChangeReturnTotalUsdAttribute(): float
    {
        $rate = (float) ($this->rate ?: 1);
        return round((float)$this->change_return_usd + ((float)$this->change_return_bs / max($rate, 0.000001)), 2);
    }

    public function getWhatsappTextAttribute(): string
    {
        $lines = [];
        $lines[] = 'Hola' . ($this->customer_name ? ' ' . $this->customer_name : '') . ',';
        $lines[] = 'Te recordamos tu compra del ' . $this->created_at->format('d/m/Y') . '.';
        $lines[] = 'Importe: $' . number_format($this->total_usd, 2) . ' (' . number_format($this->total_bs, 2) . ' Bs).';
        $lines[] = 'Productos: ' . $this->items->sum('quantity') . ' unidades.';
        if ($this->due_date) {
            $lines[] = 'Fecha de pago: ' . $this->due_date->format('d/m/Y') . '.';
        }
        $lines[] = 'Gracias por tu preferencia.';

        return implode("\n", $lines);
    }

    public function getWhatsappUrlAttribute(): ?string
    {
        if (!$this->customer_phone) {
            return null;
        }

        $phone = preg_replace('/[^0-9+]/', '', $this->customer_phone);
        if (!$phone) {
            return null;
        }

        return 'https://wa.me/' . ltrim($phone, '+') . '?text=' . rawurlencode($this->whatsapp_text);
    }
}
