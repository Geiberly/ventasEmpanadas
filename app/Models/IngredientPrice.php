<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IngredientPrice extends Model
{
    protected $fillable = ['ingredient_id','cost_usd','effective_from'];

    protected $casts = [
        'cost_usd' => 'decimal:4',
        'effective_from' => 'date',
    ];

    public function ingredient()
    {
        return $this->belongsTo(Ingredient::class);
    }
}
