<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key','value'];
    protected $casts = ['value' => 'string'];

    public static function getValue(string $key, $default = null)
    {
        return optional(static::where('key', $key)->first())->value ?? $default;
    }

    public static function putValue(string $key, $value): void
    {
        if (is_array($value) || is_object($value)) {
            $encoded = json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            $value = $encoded === false ? (string) $value : $encoded;
        }

        static::updateOrCreate(['key' => $key], ['value' => (string) $value]);
        Cache::forget('usd_rate');
    }

    public static function usdRate(): float
    {
        return Cache::remember('usd_rate', 300, function () {
            $raw = static::getValue('usd_rate', '40.00');
            // Permite números en string; si vienen JSON con {"rate":X}, intenta parsear.
            if (is_string($raw)) {
                $trim = trim($raw);
                // Intento parsear JSON simple {"rate":..}
                if (str_starts_with($trim, '{')) {
                    $decoded = json_decode($trim, true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded) && isset($decoded['rate'])) {
                        return (float) $decoded['rate'];
                    }
                }
                return (float) $trim;
            }
            if (is_array($raw) && isset($raw['rate'])) {
                return (float) $raw['rate'];
            }
            return 40.0;
        });
    }
}
