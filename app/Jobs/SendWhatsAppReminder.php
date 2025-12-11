<?php

namespace App\Jobs;

use App\Models\Order;
use App\Services\TwilioWhatsAppService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendWhatsAppReminder implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $orderId) {}

    public function handle(TwilioWhatsAppService $wa): void
    {
        $order = Order::with(['customer', 'items.product'])->find($this->orderId);
        if (!$order || !$order->customer) return;

        // Número E.164: ej. 58 + número (sin +)
        $to = $order->customer->phone_e164 ?? null;
        if (!$to) return;

        $customerName = trim($order->customer->name ?? 'cliente');

        // Lista de ítems: "3x Empanada de queso ($6.00)"
        $lines = [];
        foreach ($order->items as $it) {
            $name  = $it->product->name ?? 'Producto';
            $qty   = (int)($it->quantity ?? 1);
            $price = (float)($it->price_usd ?? 0);
            $lines[] = "{$qty}x {$name} ($" . number_format($qty * $price, 2) . ")";
        }
        $itemsText = implode("\n• ", $lines);

        $total = number_format((float)($order->total_usd ?? 0), 2);
        $due   = optional($order->due_date)->format('d/m/Y') ?? '—';

        // Opcional: link al ticket si existe route('cajera.orders.ticket', $order)
        $ticketUrl = url("/cajera/ventas/{$order->id}/ticket");

        $msg = "Hola {$customerName} 👋\n"
             . "Tu **compra a crédito** en *Lupe’s Lunch* quedó registrada.\n\n"
             . "🧾 Detalle:\n"
             . "• {$itemsText}\n"
             . "Total: $" . $total . "\n"
             . "Fecha de pago: {$due}\n\n"
             . "Ticket: {$ticketUrl}\n"
             . "Gracias por preferirnos 💛";

        // Enviar
        $wa->sendMessage($to, $msg);
    }
}
