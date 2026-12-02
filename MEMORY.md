# MEMORY.md — Estado de Arquitectura y Sesiones

## Estado Actual: FASE 2 COMPLETADA (2026-12-02)
Catálogo real, búsqueda inteligente, ficha de producto completa y carrito con checkout idempotente (`idempotency_key`) + descuento seguro de stock (`DB::transaction` + `lockForUpdate`) e IVA configurable.

## Decisiones Técnicas Clave
- **Impuestos configurables (`config/store.php`):** `STORE_TAX_ENABLED`, `STORE_TAX_RATE` (`0.21`) y `STORE_TAX_LABEL` (`IVA (21%)`).
- **Esquema Fase 2 (`2026_12_02_000001_add_phase2_fields_to_products_and_orders`):**
  - `products.gallery` (JSON) para galería de imágenes.
  - `orders.idempotency_key` (unique), `orders.tax_rate`, `orders.tax_amount`, `orders.total`, `orders.internal_notes`.
- **Checkout Idempotente (`CartDrawer.php`):**
  - Cada snapshot del carrito mantiene un `idempotencyKey` (`#[Locked]`) que rota solo al modificar ítems o modo de precios.
  - `checkoutWhatsApp()` usa `DB::transaction()` + `lockForUpdate()` para validar stock, descontarlo atómicamente y evitar duplicados por doble clic o reintentos.
- **Ficha SEO (`products/show.blade.php`):** Badge de stock real, galería, tabla de compatibilidades y CTA doble (Carrito + WhatsApp con SKU).

## Archivos y Endpoints Existentes
- **Web:**
  - `GET /` → `home.blade.php`
  - `GET /repuestos/{product:slug}` → `products/show.blade.php`
  - `GET /sitemap.xml` → `seo/sitemap.blade.php`

## Próximo Paso: FASE 3 — Backoffice del Cliente
Plan técnico aprobado para Fase 3:
1. Migración de `users.role` (`admin` / `customer`), Policies (`ProductPolicy`, `OrderPolicy`), login con `RateLimiter` anti fuerza bruta.
2. Panel `/admin` limpio y protegido: CRUD de catálogo + subida de fotos + edición rápida precio/stock + importador masivo CSV.
3. Gestión de pedidos (folio único, estados `Nuevo`, `En preparación`, `Listo`, `Entregado`, `Cancelado`, `internal_notes` separadas del comprobante imprimible/PDF) y métricas reales (stock bajo, pedidos del día/semana).
4. Tests de autorización (cliente bloqueado en `/admin`), CRUD, CSV y rate limiting.
