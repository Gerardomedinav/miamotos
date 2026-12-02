<?php

namespace App\Actions;

class BuildWhatsAppOrderMessageAction
{
    public const WHATSAPP_LINES = [
        'line1' => '5493704825728',
        'line2' => '5493705454022',
    ];

    /**
     * Build a pre-formatted WhatsApp click-to-chat URL with sanitized order summary.
     *
     * @param  array<int, array{name: string, sku: string, quantity: int, unit_price: float, line_total: float}>  $items
     */
    public function execute(
        array $items,
        string $pricingMode,
        float $subtotal,
        string $lineKey = 'line1',
        ?string $orderNumber = null,
        ?string $customerName = null,
        float $taxAmount = 0.0,
        ?float $total = null,
        ?string $taxLabel = null
    ): string {
        $phone = self::WHATSAPP_LINES[$lineKey] ?? self::WHATSAPP_LINES['line1'];
        $modeLabel = $pricingMode === 'mayorista' ? 'MAYORISTA (Taller / Revendedor)' : 'MINORISTA';
        $finalTotal = $total ?? ($subtotal + $taxAmount);

        $lines = [
            '🏍️ *NUEVO PEDIDO - MIA MOTOREPUESTOS*',
            $orderNumber ? "📋 *Pedido:* {$orderNumber}" : null,
            "🏷️ *Lista:* {$modeLabel}",
            $customerName ? '👤 *Cliente:* '.strip_tags(trim($customerName)) : null,
            '',
            '*Detalle de repuestos:*',
        ];

        foreach ($items as $item) {
            $unit = number_format($item['unit_price'], 0, ',', '.');
            $lineTotal = number_format($item['line_total'], 0, ',', '.');
            $lines[] = "• {$item['quantity']}x {$item['name']} (SKU: {$item['sku']}) — \${$unit} c/u | Subtotal: \${$lineTotal}";
        }

        $formattedSubtotal = number_format($subtotal, 0, ',', '.');
        $formattedTotal = number_format($finalTotal, 0, ',', '.');

        $lines[] = '';
        $lines[] = "🧾 *Subtotal:* \${$formattedSubtotal}";
        if ($taxAmount > 0) {
            $label = $taxLabel ?: 'IVA';
            $lines[] = "🏛️ *{$label}:* \$".number_format($taxAmount, 0, ',', '.');
        }
        $lines[] = "💰 *TOTAL: \${$formattedTotal}*";
        $lines[] = '📍 *Horario de atención:* Lun a Dom 7:30 a 21:00 hs';

        $message = implode("\n", array_filter($lines, fn ($line) => $line !== null));

        return 'https://wa.me/'.$phone.'?text='.rawurlencode($message);
    }
}
