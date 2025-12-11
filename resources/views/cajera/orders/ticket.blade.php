<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <title>Ticket {{ $order->number }}</title>
    <style>
      @page { size: 80mm auto; margin: 5mm; }
      body { font-family: 'Helvetica Neue', Arial, sans-serif; margin: 0; padding: 0; background: #f9fafb; }
      .ticket { width: 78mm; margin: 0 auto; background: #fff; padding: 12px 14px 20px; border-radius: 12px; box-shadow: 0 12px 30px rgba(15, 23, 42, 0.12); }
      h1, h2, h3, p, span, th, td { margin: 0; padding: 0; }
      .brand { text-align: center; margin-bottom: 14px; }
      .brand h1 { font-size: 17px; letter-spacing: 0.08em; text-transform: uppercase; color: #1f2937; }
      .brand p { font-size: 11px; color: #6b7280; }
      .divider { margin: 10px 0; height: 1px; background: linear-gradient(90deg, transparent, rgba(99, 102, 241, 0.4), transparent); }
      .meta { font-size: 11px; color: #374151; margin-bottom: 10px; }
      .meta strong { color: #111827; }
      table { width: 100%; border-collapse: collapse; margin-top: 8px; font-size: 11px; }
      th { text-align: left; font-weight: 600; color: #4b5563; padding-bottom: 4px; }
      td { padding: 3px 0; color: #111827; vertical-align: top; }
      .text-right { text-align: right; }
      .text-center { text-align: center; }
      .totals { margin-top: 10px; font-size: 11px; }
      .totals .row { display: flex; justify-content: space-between; padding: 2px 0; }
      .totals .label { color: #4b5563; }
      .totals .value { color: #111827; font-weight: 600; }
      .highlight { background: rgba(99, 102, 241, 0.08); border-radius: 6px; padding: 6px 8px; margin-top: 8px; color: #4338ca; font-size: 11px; }
      .footer { margin-top: 12px; text-align: center; font-size: 10px; color: #6b7280; }
      .footer p { margin-bottom: 4px; }
      .qr { display: flex; justify-content: center; margin-top: 10px; }
      .qr img { width: 110px; height: 110px; border-radius: 12px; box-shadow: 0 6px 18px rgba(79, 70, 229, 0.2); }

      @media print {
        body { background: #fff; }
        .ticket { box-shadow: none; border-radius: 0; padding: 12px; }
        .footer { color: #111827; }
        .highlight { color: #1f2937; background: rgba(99, 102, 241, 0.16); }
        .qr img { box-shadow: none; }
      }
    </style>
  </head>
  <body>
    @php
      $config = config('ticket');
      $business = $config['business'];
      $location = $config['location'];
      $footer = $config['footer'];
      $paidUsd = $order->paid_usd;
      $paidBs = $order->paid_bs;
      $changeUsd = $order->change_usd;
      $changeBs = $order->change_bs;
      $changeCreditUsd = $order->change_credit_usd;
      $changeCreditBs = $order->change_credit_bs;
      $hasChangeReturn = ($changeUsd ?? 0) > 0 || ($changeBs ?? 0) > 0;
      $hasChangeCredit = ($changeCreditUsd ?? 0) > 0 || ($changeCreditBs ?? 0) > 0;
    @endphp

    <div class="ticket">
      <div class="brand">
        <h1>{{ $business['name'] }}</h1>
        <p>{{ $business['legal_name'] }}</p>
        <p>{{ $business['tax_id'] }} — {{ $business['address'] }}</p>
        <p>{{ $business['phone'] }} @if($business['website']) • {{ $business['website'] }} @endif</p>
      </div>

      <div class="meta">
        <p><strong>Ticket:</strong> {{ $order->number }}</p>
        <p><strong>Fecha:</strong> {{ $order->created_at->format('d/m/Y H:i:s') }}</p>
        <p><strong>Cajero:</strong> {{ $order->user?->name }} • <strong>Terminal:</strong> {{ $location['register_id'] }}</p>
        <p><strong>Establecimiento:</strong> {{ $location['store_id'] }}</p>
        @if($order->customer_name)
          <p><strong>Cliente:</strong> {{ $order->customer_name }} @if($order->customer_document) — {{ $order->customer_document }} @endif</p>
        @endif
      </div>

      <div class="divider"></div>

      <table>
        <thead>
          <tr>
            <th>Descripción</th>
            <th class="text-center">Cant.</th>
            <th class="text-right">P. Unit</th>
            <th class="text-right">Importe</th>
          </tr>
        </thead>
        <tbody>
          @foreach($order->items as $item)
            <tr>
              <td>
                {{ $item->product_name }}
                @if($item->product?->sku)
                  <div style="color:#6b7280;font-size:9px;">SKU: {{ $item->product->sku }}</div>
                @endif
              </td>
              <td class="text-center">{{ $item->quantity }}</td>
              <td class="text-right">${{ number_format($item->unit_price_usd, 2) }}</td>
              <td class="text-right">${{ number_format($item->total_usd, 2) }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>

      <div class="divider"></div>

      <div class="totals">
        <div class="row">
          <span class="label">Subtotal</span>
          <span class="value">${{ number_format($order->total_usd, 2) }}</span>
        </div>
        <div class="row">
          <span class="label">Total Bs</span>
          <span class="value">{{ number_format($order->total_bs, 2) }} Bs</span>
        </div>
        <div class="row">
          <span class="label">Pagado</span>
          <span class="value">${{ number_format($paidUsd, 2) }} ({{ number_format($paidBs, 2) }} Bs)</span>
        </div>
        @if($hasChangeReturn || $hasChangeCredit)
          <div class="highlight">
            <div class="row" style="padding:0;">
              <span>Desglose de cambio</span>
            </div>
            @if($hasChangeReturn)
              <div class="row" style="padding:0; font-size:10px;">
                <span>Entregado</span>
                <span>
                  @if ($changeUsd > 0)
                    ${{ number_format($changeUsd, 2) }}
                  @endif
                  @if ($changeUsd > 0 && $changeBs > 0)
                     / 
                  @endif
                  @if ($changeBs > 0)
                    {{ number_format($changeBs, 2) }} Bs
                  @endif
                </span>
              </div>
            @endif
            @if($hasChangeCredit)
              <div class="row" style="padding:0; font-size:10px;">
                <span>Saldo a favor</span>
                <span>
                  @if ($changeCreditUsd > 0)
                    ${{ number_format($changeCreditUsd, 2) }}
                  @endif
                  @if ($changeCreditUsd > 0 && $changeCreditBs > 0)
                     / 
                  @endif
                  @if ($changeCreditBs > 0)
                    {{ number_format($changeCreditBs, 2) }} Bs
                  @endif
                </span>
              </div>
            @endif
            @if($hasChangeCredit && $hasChangeReturn)
              <p>Parte del cambio qued� registrada como saldo a favor.</p>
            @elseif($hasChangeCredit)
              <p>El cliente dej� el excedente como saldo a favor.</p>
            @else
              <p>Monto devuelto al cliente.</p>
            @endif
          </div>
        @endif
        @if($order->is_credit && $order->balance_usd > 0)
          <div class="highlight" style="background: rgba(245, 158, 11, 0.12); color:#92400e;">
            <div class="row" style="padding:0;">
              <span>Saldo pendiente</span>
              <span>${{ number_format($order->balance_usd, 2) }} ({{ number_format($order->balance_bs, 2) }} Bs)</span>
            </div>
            @if($order->due_date)
              <p>Fecha límite: {{ $order->due_date->format('d/m/Y') }}</p>
            @endif
          </div>
        @endif
      </div>

      <div class="totals" style="margin-top:12px;">
        <div class="row">
          <span class="label">Métodos de pago:</span>
        </div>
        @forelse ($order->payments as $payment)
          <div class="row" style="font-size:10px;">
            <span>{{ $payment->method_label }} @if($payment->reference) • Ref: {{ $payment->reference }} @endif</span>
            <span>
              @if ($payment->currency === 'USD')
                ${{ number_format($payment->amount_usd, 2) }}
              @else
                {{ number_format($payment->amount_bs, 2) }} Bs
              @endif
            </span>
          </div>
        @empty
          <div class="row" style="font-size:10px;">
            <span>Sin pagos registrados</span>
          </div>
        @endforelse
      </div>

      <div class="divider"></div>

      <div class="footer">
        <p>{{ $footer['message'] }}</p>
        <p>{{ $footer['policy'] }}</p>
        <p>Gracias por confiar en {{ $business['name'] }}.</p>
        <div class="qr">
          <img src="{{ 'https://api.qrserver.com/v1/create-qr-code/?size=140x140&data=' . urlencode($footer['qr_url']) }}" alt="QR">
        </div>
      </div>
    </div>

    <script>
      window.addEventListener('load', () => {
        setTimeout(() => window.print(), 300);
      });
    </script>
  </body>
</html>

