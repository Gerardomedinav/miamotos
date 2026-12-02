# MEMORY.md — Estado de Arquitectura y Sesiones

## Estado Actual: FASE 4 COMPLETADA (2026-12-02)
API REST v1 lista para n8n + YCloud 24/7, con autenticación Bearer/X-API-Key, rate limiting (`api_v1`), búsqueda tolerante a typos, pedidos idempotentes, cotizaciones rápidas, webhook YCloud, panel de Auditoría del Agente, `API_DOCS.md` y `n8n_workflow_blueprint.json`.

## Endpoints API v1 Creados (`routes/api.php`)
- `GET /api/v1/products/search?q=...&moto=...` (`ApiKeyMiddleware` + `throttle:api_v1`)
- `GET /api/v1/products/{sku}`
- `POST /api/v1/orders` (idempotente con `idempotency_key`, `lockForUpdate` y folio único)
- `POST /api/v1/quotes` (presupuestos con subtotal, IVA y `valid_until`)
- `POST /api/v1/webhooks/ycloud` (validación `X-Webhook-Token` / `X-YCloud-Signature` + logging en `agent_query_logs`)
- `GET /admin/agent-audit` (Auditoría de búsquedas sin stock y actividad del agente IA)

## Documentación y Blueprint
- `API_DOCS.md`
- `n8n_workflow_blueprint.json`

## Próximo Paso: FASE 5 — Endurecimiento, QA Total y Despliegue (VPS / Coolify Ready)
Plan técnico aprobado para Fase 5:
1. Auditoría completa `.gemini/skills/qa-checklist.md` (headers HTTP, SQLi, XSS, CSRF, sin secretos hardcodeados).
2. Crear `Dockerfile`, `docker-compose.yml` y actualizar `.env.example` para Coolify / VPS.
3. Crear `DEPLOY.md` con guía paso a paso de despliegue, variables de entorno (incluyendo YCloud/n8n) y checklist post-despliegue.
4. Ejecutar suite completa de tests 100% en verde y `npm run build` limpio.
