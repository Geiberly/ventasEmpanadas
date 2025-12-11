<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cierre de Caja</title>
    <style>
        body { font-family: sans-serif; margin: 25px; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 24px; }
        .header p { margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-right { text-align: right; }
        .total-row { background-color: #e8e8e8; font-weight: bold; }
        .section-title { font-size: 16px; font-weight: bold; margin-top: 25px; margin-bottom: 10px; border-bottom: 1px solid #ccc; padding-bottom: 5px;}
        .summary-box { border: 1px solid #ccc; padding: 15px; margin-top: 20px; }
        .summary-box h2 { margin-top: 0; }
        .summary-box table { margin-bottom: 0; }
        .summary-box table td { border: none; padding: 4px 0; }
        .footer-note { font-size: 10px; color: #777; margin-top: 15px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Reporte de Cierre de Caja</h1>
        <p><strong>Cajera:</strong> {{ $session->user->name ?? 'N/A' }}</p>
        <p><strong>Apertura:</strong> {{ $session->opened_at->format('d/m/Y H:i A') }}</p>
        <p><strong>Cierre:</strong> {{ $session->closed_at->format('d/m/Y H:i A') }} por {{ $session->closer->name ?? 'N/A' }}</p>
    </div>

    <h2 class="section-title">Resumen por método de pago (valores netos, sin vuelto)</h2>
    <table>
      <thead>
        <tr>
          <th>Método</th>
          <th class="text-right">Total Bs</th>
          <th class="text-right">Total USD</th>
        </tr>
      </thead>
      <tbody>
        @foreach($summaryNet as $key => $data)
          @if(($data['usd'] > 0 || $data['bs'] > 0))
            <tr>
              <td>{{ $methodLabels[$key] ?? $key }}</td>
              <td class="text-right">{{ number_format($data['bs'], 2, ',', '.') }} Bs</td>
              <td class="text-right">${{ number_format($data['usd'], 2, ',', '.') }}</td>
            </tr>
          @endif
        @endforeach
        <tr class="total-row">
          <td><strong>TOTAL POR MÉTODOS (neto)</strong></td>
          <td class="text-right"><strong>{{ number_format($totalByMethodsNet['bs'] ?? 0, 2, ',', '.') }} Bs</strong></td>
          <td class="text-right"><strong>${{ number_format($totalByMethodsNet['usd'] ?? 0, 2, ',', '.') }}</strong></td>
        </tr>
      </tbody>
    </table>

    <div class="summary-box">
        <h2 class="section-title">Totales Consolidados</h2>
        <table>
            <tbody>
                <tr style="font-size: 1.2em;">
                    <td><strong>TOTAL NETO EN CAJA (sin crédito)</strong></td>
                    <td class="text-right"><strong>{{ number_format($netInCash['bs'] ?? 0, 2, ',', '.') }} Bs</strong></td>
                    <td class="text-right"><strong>${{ number_format($netInCash['usd'] ?? 0, 2, ',', '.') }}</strong></td>
                </tr>
                <tr>
                    <td>Total Vuelto Entregado</td>
                    <td class="text-right">{{ number_format($totalChange['bs'] ?? 0, 2, ',', '.') }} Bs</td>
                    <td class="text-right">${{ number_format($totalChange['usd'] ?? 0, 2, ',', '.') }}</td>
                </tr>
                 <tr class="total-row" style="font-size: 1.3em;">
                    <td><strong>TOTAL GENERAL DE VENTAS (incluye crédito)</strong></td>
                    <td class="text-right"><strong>{{ number_format($totals->bs ?? 0, 2, ',', '.') }} Bs</strong></td>
                    <td class="text-right"><strong>${{ number_format($totals->usd ?? 0, 2, ',', '.') }}</strong></td>
                </tr>
            </tbody>
        </table>
         <p class="footer-note">Nota: El vuelto se descuenta del método de pago indicado en cada orden para calcular los valores netos.</p>
    </div>

    <h2 class="section-title">Órdenes procesadas ({{ $session->orders->count() }})</h2>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Cliente</th>
                <th>Fecha</th>
                <th class="text-right">Total Bs</th>
                <th class="text-right">Total USD</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($session->orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ $order->created_at->format('d/m/Y h:i a') }}</td>
                    <td class="text-right">{{ number_format($order->total_bs, 2, ',', '.') }} Bs</td>
                    <td class="text-right">${{ number_format($order->total_usd, 2, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
