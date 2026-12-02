# SOP: UI Motorsport & Conversión (`.gemini/skills/ui-motorsport.md`)

## 1. Paleta y Contraste (WCAG 2.1 AA)
- **Fondos:** `#050507` (Obsidian) y `#0B0C10` (Graphite). Superficies `.chrome-surface` con borde `rgba(156, 163, 175, 0.18)`.
- **Acentos:** Dorado metálico (`#D4AF37`, `#F59E0B`, `#FDE68A`) exclusivamente para CTAs principales, precios mayoristas y estados activos. Púrpura (`#7E22CE`, `#A855F7`) para aura de marca y título principal.
- **Contraste mínimo:** `4.5:1` en texto normal, `3:1` en títulos grandes sobre video/overlay.

## 2. Layout Mobile-First y Responsivo
- **375px (Móvil):** `overflow-x-hidden`, navbar en 1 fila compacta, filtros/categorías colapsables, CTAs `w-full sm:w-auto`, áreas táctiles `min-h-[44px]`.
- **Video de fondo:** `.webm` fijo con `object-[74%_center]` en móvil para centrar la bailarina, `object-center` en `lg:`.
- **1440px (Desktop):** Contenedor `max-w-7xl`, grillas `lg:grid-cols-4` / `xl:grid-cols-3`, sidebar de filtros siempre visible (`lg:block`).

## 3. Micro-interacciones, Parallax y Rendimiento
- Usar Alpine.js para estados locales de UI (drawers, toggles, acordeones) sin llamadas innecesarias a Livewire.
- GSAP ScrollTrigger solo con `transform` y `opacity` (`will-change-transform`).
- Pausar `<video>` y `<canvas>` cuando `visibilitychange`, o cuando `prefers-reduced-motion: reduce` o el botón accesible `#toggle-bg-motion` esté activo.
- Todas las imágenes de catálogo deben llevar `loading="lazy"`.
