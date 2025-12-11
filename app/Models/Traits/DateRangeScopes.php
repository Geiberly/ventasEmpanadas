<?php

namespace App\Models\Traits;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

trait DateRangeScopes
{
    public function scopeBetweenDates(Builder $q, $from, $to): Builder
    {
        return $q->whereBetween('created_at', [$from, $to]);
    }

    public function scopeToday(Builder $q): Builder
    {
        $now = now();
        return $this->scopeBetweenDates($q, $now->copy()->startOfDay(), $now->copy()->endOfDay());
    }

    public function scopeThisWeek(Builder $q): Builder
    {
        $now = now();
        return $this->scopeBetweenDates($q, $now->copy()->startOfWeek(), $now->copy()->endOfWeek());
    }
}
