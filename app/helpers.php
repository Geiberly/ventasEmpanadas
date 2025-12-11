<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

/**
 * Lee una clave de settings con cache (60 min).
 */
if (! function_exists('setting')) {
    function setting(string $key, $default = null)
    {
        return Cache::remember("setting:{$key}", 3600, function () use ($key, $default) {
            $row = Setting::query()->where('key', $key)->first();
            return $row?->value ?? $default;
        });
    }
}

/**
 * Guarda/actualiza una clave y refresca el cache.
 */
if (! function_exists('setting_put')) {
    function setting_put(string $key, $value): void
    {
        \App\Models\Setting::updateOrCreate(['key' => $key], ['value' => (string) $value]);
        Cache::forget("setting:{$key}");
    }
}
