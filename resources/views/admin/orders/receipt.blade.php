<!DOCTYPE html>
<html lang="es-AR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Comprobante {{ $order->order_number }} | Mia Motorepuestos</title>
    <style>
        body { font-family: Arial, sans-serif; color: #111827; margin: 2rem; }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #111827; padding-bottom: 1rem; margin-bottom: 1.5rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { border-bottom: 1px solid #e5e7eb; padding: 0.6rem 0.4rem; text-align: left; font-size: 0.9rem; }
        .totals { margin-top: 1.5rem; text-align: right; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 1rem;">
        <button onclick="window.print()" style="padding: 8px 16px; background: #111827; color: #fff; border: none; border-radius: 6px; cursor: pointer;">
            Imprimir / Guardar PDF
        </button>
    </div>

    <div class="header">
        <div>
            <h1 style="margin: 0; font-size: 1.4rem;">MIA MOTOREPUESTOS</h1>
            <p style="margin: 4px 0; font-size: 0.85rem;">@mia_motorepuestos.23 • Lun a Dom 7:30 a 21:00 hs</p>
            <p style="margin: 0; font-size: 0.85rem;">WhatsApp: 3704-825728 / 3705-454022</p>
        </div>
        <div style="text-align: right;">
            <strong style="font-size: 1.1rem;">Folio: {{ $order->order_number }}</strong>
            <p style="margin: 4px 0; font-size: 0.85rem;">Fecha: {{ $order->created_at->format('d/m/Y H:i') }}</p>
            <p style="margin: 0; font-size: 0.85rem;">Lista: {{ strtoupper($order->pricing_mode) }}</p>
        </div>
    </div>

    @if($order->customer_name)
        <p><strong>Cliente:</strong> {{ $order->customer_name }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>SKU</th>
                <th>Repuesto</th>
                <th>Cant.</th>
                <th>Unitario</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->sku }}</td>
                    <td>{{ $item->product_name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>${{ number_format((float) $item->unit_price, 0, ',', '.') }}</td>
                    <td>${{ number_format((float) $item->line_total, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <p>Subtotal: <strong>${{ number_format((float) $order->subtotal, 0, ',', '.') }}</strong></p>
        @if((float) $order->tax_amount > 0)
            <p>IVA ({{ number_format((float) $order->tax_rate * 100, 0) }}%): <strong>${{ number_format((float) $order->tax_amount, 0, ',', '.') }}</strong></p>
        @endif
        <p style="font-size: 1.2rem;">TOTAL: <strong>${{ number_format((float) ($order->total > 0 ? $order->total : $order->subtotal), 0, ',', '.') }}</strong></p>
    </div>
</body>
</html>
