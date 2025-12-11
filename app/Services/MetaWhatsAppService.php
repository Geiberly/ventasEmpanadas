<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class MetaWhatsAppService
{
    protected string $token;
    protected string $phoneId;
    protected string $apiBase;

    public function __construct()
    {
        $this->token   = config('services.meta_whatsapp.token');
        $this->phoneId = config('services.meta_whatsapp.phone_id');
        $this->apiBase = rtrim(config('services.meta_whatsapp.api_url'), '/');
    }

    protected function endpoint(): string
    {
        return "{$this->apiBase}/{$this->phoneId}/messages";
    }

    /** Normaliza VE a E.164 sin '+' (0412... -> 58412..., +58 412 -> 58412...) */
    public static function normalizeVeE164(?string $raw): ?string
    {
        if (blank($raw)) return null;
        $digits = preg_replace('/\D+/', '', $raw);
        if (!$digits) return null;
        if (Str::startsWith($digits, '58')) return $digits;
        if (Str::startsWith($digits, '0'))  return '58'.substr($digits, 1);
        if (strlen($digits) >= 10)          return '58'.$digits;
        return null;
    }

    /** Enviar texto simple (requiere ventana activa de 24h o número agregado como tester) */
    public function sendText(string $toE164, string $body): array
    {
        $payload = [
            'messaging_product' => 'whatsapp',
            'to'   => $toE164,   // ej: 584121234567 (sin +)
            'type' => 'text',
            'text' => ['body' => $body],
        ];

        return Http::withToken($this->token)
            ->acceptJson()
            ->post($this->endpoint(), $payload)
            ->throw()
            ->json();
    }

    /** (Opcional) Enviar plantilla aprobada para iniciar fuera de 24h */
    public function sendTemplate(string $toE164, string $name, string $lang='es', array $components=[]): array
    {
        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $toE164,
            'type' => 'template',
            'template' => [
                'name' => $name,
                'language' => ['code' => $lang],
                'components' => $components,
            ],
        ];

        return Http::withToken($this->token)
            ->acceptJson()
            ->post($this->endpoint(), $payload)
            ->throw()
            ->json();
    }
}
