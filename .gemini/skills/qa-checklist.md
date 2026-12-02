# SOP: QA, Seguridad y Checklist DAME (`.gemini/skills/qa-checklist.md`)

## 1. Seguridad OWASP Obligatoria
- **Livewire:** Propiedades sensibles (IDs, precios, carrito) marcadas con `#[Locked]`. Inputs públicos validados con `#[Validate]`.
- **Rate Limiting:** Aplicado en búsquedas, agregado al carrito, creación de pedidos, login y endpoints API.
- **XSS / SQLi / CSRF:** Escapar siempre con `{{ }}` en Blade. Usar Eloquent/Query Builder parametrizado. Tokens CSRF activos en web; Bearer/API Key en `/api/v1`.
- **Headers HTTP:** `SecurityHeadersMiddleware` activo (`CSP`, `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy`).
- **Secretos:** Prohibido hardcodear tokens/claves de YCloud, n8n o BD en código; usar `.env` y `config()`.

## 2. Integridad de Datos y Concurrencia
- Todo pedido debe tener folio único (`MIA-YYMMDD-XXXX`) y `idempotency_key` único (Fase 2+).
- El descuento de stock debe ejecutarse dentro de `DB::transaction()` con `lockForUpdate()`.
- Separar estrictamente `internal_notes` (solo Admin) de los comprobantes/respuestas visibles al cliente.

## 3. Verificación DAME (Obligatoria al cierre de cada fase)
1. `npm run build` → Exit code 0, sin errores de Vite/Tailwind.
2. `php artisan test` → 100% de tests en verde (sin tests saltados).
3. Consola/Logs → 0 errores PHP/JS en `storage/logs/laravel.log` y navegador.
4. Responsive → Verificar layout en `375px` (mobile) y `1440px` (desktop).
