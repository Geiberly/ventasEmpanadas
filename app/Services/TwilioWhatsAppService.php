<?php

namespace App\Services;

use Twilio\Rest\Client;

class TwilioWhatsAppService
{
    protected $twilio;
    protected $from;

    public function __construct()
    {
        $this->twilio = new Client(env('TWILIO_SID'), env('TWILIO_TOKEN'));
        $this->from = env('TWILIO_WHATSAPP_FROM');
    }

    public function sendMessage(string $to, string $message)
    {
        // Asegúrate de enviar el número en formato E.164 (ej: 584121234567)
        $to = "whatsapp:+{$to}";

        return $this->twilio->messages->create($to, [
            'from' => $this->from,
            'body' => $message,
        ]);
    }
}
