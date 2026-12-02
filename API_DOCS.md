# API REST v1 — Mia Motorepuestos (YCloud + n8n 24/7)

## Autenticación y Rate Limiting
- **Base URL:** `https://tu-dominio.com/api/v1`
- **Auth:** `Authorization: Bearer <MIA_API_KEY>` o header `X-API-Key: <MIA_API_KEY>`.
- **Rate Limit:** 60 requests por minuto (`throttle:api_v1`).

---

## 1. Buscar Repuestos (Tolerante a errores tipográficos)
`GET /api/v1/products/search?q=cilndro&moto=Honda+Wave&limit=5`

- **Respuesta 200:**
```json
{
  "query": "cilndro",
  "moto": "Honda Wave",
  "count": 1,
  "data": [
    {
      "sku": "MIA-MOT-001",
      "oem_code": "12100-KWW-740",
      "name": "Kit Cilindro Completo Honda Wave 110S",
      "retail_price": 68500,
      "wholesale_price": 52900,
      "stock": 24,
      "in_stock": true,
      "url": "https://tu-dominio.com/repuestos/kit-cilindro-honda-wave-110s"
    }
  ]
}
```

## 2. Disponibilidad por SKU
`GET /api/v1/products/{sku}`

## 3. Crear Pedido Idempotente desde WhatsApp
`POST /api/v1/orders`
```json
{
  "idempotency_key": "wa-msg-998877",
  "pricing_mode": "minorista",
  "customer_name": "Juan Pérez",
  "customer_phone": "+5493704112233",
  "whatsapp_line": "line1",
  "items": [
    { "sku": "MIA-MOT-001", "quantity": 1 }
  ]
}
```
- **201 Created** (nuevo pedido con folio único `MIA-YYMMDD-XXXX` y stock descontado con `lockForUpdate`).
- **200 OK** (`idempotent_replay: true` si se repite `idempotency_key`).
- **422 Unprocessable Entity** si no hay stock suficiente.

## 4. Generar Cotización / Presupuesto Rápido (*Speed to Lead*)
`POST /api/v1/quotes`
- Mismo payload de `items`, `pricing_mode` y `customer_name`. Devuelve `quote_number`, `subtotal`, `tax_amount`, `total` y `valid_until` (+48h).

## 5. Webhook YCloud
`POST /api/v1/webhooks/ycloud`
- Header requerido si `YCLOUD_WEBHOOK_SECRET` está definido: `X-Webhook-Token` o `X-YCloud-Signature`.
- Registra mensajes entrantes en `agent_query_logs` para auditoría.
