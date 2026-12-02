# MEMORY.md — Estado de Arquitectura y Sesiones

## Estado Actual: FASE 1 COMPLETADA (2026-12-02)
Sitio vivo de alta conversión completado con buscador protagonista en el Hero, accesos rápidos por marca/cilindrada/categoría, botón flotante de WhatsApp contextual y verificación DAME en verde.

## Decisiones Técnicas Clave
- **Laravel 13 + Livewire 4:** Action Classes (`CalculatePriceAction`, `BuildWhatsAppOrderMessageAction`) + componentes (`StoreHeader`, `CatalogExplorer`, `CartDrawer`).
- **Conversión en Hero (Fase 1):** Formulario Alpine en `home.blade.php` conectado vía `quick-search-updated`, `quick-brand`, `quick-cc` y `select-category` a `CatalogExplorer.php` con scroll suave hacia `#catalogo`.
- **Caché compatible con Laravel 13:** `catalog:categories`, `catalog:brands` y `seo:sitemap` cachean arrays planos/strings por `serializable_classes => false`.
- **Proxy/HTTPS & Branding:** `TrustProxies('*')`, `URL::forceScheme('https')` en hosts externos, `docs/BRAND_GUIDELINES.md`, `public/favicon.svg`, JSON-LD `AutoPartsStore` y `Product`, botón flotante WhatsApp contextual.

## Archivos y Endpoints Existentes
- **Web:**
  - `GET /` → `home.blade.php` (Hero + Buscador/Accesos Rápidos + Categorías + `CatalogExplorer`)
  - `GET /repuestos/{product:slug}` → `products/show.blade.php` (Ficha SEO con `loading="lazy"`)
  - `GET /sitemap.xml` → `seo/sitemap.blade.php`
- **Skills locales:** `.gemini/skills/ui-motorsport.md`, `.gemini/skills/qa-checklist.md`.

## Próximo Paso: FASE 2 — Catálogo Real, Búsqueda Inteligente y Carrito Idempotente
Plan técnico aprobado para Fase 2:
1. Migración para `products.gallery` (JSON) e `orders.idempotency_key` (unique), `orders.tax_amount`, `orders.tax_rate`.
2. Mejora de `products/show.blade.php` con badge de stock real, tabla de compatibilidades y CTA doble (Agregar al carrito / Pedir directo por WhatsApp con SKU).
3. Checkout idempotente en `CartDrawer.php` con `DB::transaction()` + `lockForUpdate()` para descuento seguro de stock e impuestos configurables.
4. Tests de concurrencia/idempotencia, filtros combinables y stock.
