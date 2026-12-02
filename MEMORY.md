# MEMORY.md — Estado de Arquitectura y Sesiones

## Estado Actual: FASE 3 COMPLETADA (2026-12-02)
Backoffice completo (`/admin`) con autenticación protegida, roles (`admin`/`customer`), Policies, rate limiting anti fuerza bruta, CRUD + subida de fotos + edición rápida + importador CSV, gestión de pedidos con notas internas separadas y comprobante imprimible/PDF.

## Decisiones Técnicas Clave
- **Roles y Seguridad (`/admin`):**
  - `users.role` (`admin` / `customer`) + `User::isAdmin()`, `ProductPolicy`, `OrderPolicy`, `EnsureAdminMiddleware` (`admin` alias en `bootstrap/app.php`).
  - `AdminAuthController`: `RateLimiter` de 5 intentos/min por `email|ip`.
- **Catálogo Admin (`/admin/products`):**
  - Alta con subida de foto validada (`jpg,jpeg,png,webp`, máx 2MB), edición rápida inline de precio/stock e importador masivo CSV.
- **Pedidos y Comprobante (`/admin/orders`):**
  - Estados (`pending_whatsapp`, `Nuevo`, `En preparación`, `Listo`, `Entregado`, `Cancelado`) + `internal_notes` (solo Admin; nunca se renderizan en `/admin/orders/{order}/receipt`).
  - Métricas reales en `/admin`: pedidos de hoy/semana, facturación semanal, alertas de stock bajo (`<= 10`) y top repuestos por `search_hits`.

## Próximo Paso: FASE 4 — "WhatsApp que vende solo" (API + YCloud + Puente n8n 24/7)
Plan técnico aprobado para Fase 4:
1. API REST versionada `/api/v1/...` protegida con Bearer/API Key (`config/services.php` + middleware `ApiKeyMiddleware`) y `RateLimiter`:
   - `GET /api/v1/products/search?q=...&moto=...` (tolerante a typos + registro de `search_hits` y consultas sin stock para auditoría).
   - `GET /api/v1/products/{sku}`
   - `POST /api/v1/orders` (idempotente con `idempotency_key`, `lockForUpdate` y folio único).
   - `POST /api/v1/quotes` (datos listos para presupuesto PDF).
   - `POST /api/v1/webhooks/ycloud` (validación de firma/token + logging).
2. Vista de **"Auditoría del Agente"** en `/admin/agent-audit`.
3. `API_DOCS.md`, `n8n_workflow_blueprint.json` y al menos 12 tests automatizados de API.
