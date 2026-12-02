# GEMINI.md — Mia Motos (Mia Motorepuestos)

## Stack Oficial
- **Backend:** PHP 8.4+, Laravel 13 (`^13.17`), Livewire `^4.4`.
- **Frontend:** Tailwind CSS v4 (`@tailwindcss/vite`), Alpine.js, GSAP ScrollTrigger.
- **Base de Datos:** SQLite (local) / PostgreSQL o MySQL (producción).
- **Integraciones Objetivo:** WhatsApp (YCloud + n8n 24/7), Coolify/VPS Docker.

## Identidad Visual (Dark Motorsport Luxury)
- **Colores:** Obsidiana `#050507`, Grafito `#0B0C10`, Dorado `#D4AF37`/`#F59E0B`/`#FDE68A`, Púrpura `#7E22CE`/`#A855F7`, Cromado `#E5E7EB`/`#9CA3AF`.
- **Tipografía:** `Barlow Condensed` (títulos itálicos) + `Plus Jakarta Sans` (lectura/precios).
- **Fondo animado:** `public/media/mia-hero.webm` (bailarina + moto) con `object-[74%_center]` en móvil y `object-center` en desktop, parallax GSAP y `<canvas>` de destellos.

## Reglas Permanentes
0. **Súper Skill Obligatorio:** Para toda tarea de arquitectura, refactorización o auditoría, leer y aplicar obligatoriamente `.gemini/skills/laravel-master-architect.md`.
1. **Plan Mode:** Planificar antes de editar en cada fase.
2. **Seguridad OWASP:** Usar `#[Locked]` en IDs/precios de Livewire, `#[Validate]` en inputs, `RateLimiter` en búsquedas/login/pedidos, `{{ }}` en Blade (nunca `{!! !!}` con input de usuario), `SecurityHeadersMiddleware` activo.
3. **Caché segura:** Laravel 13 usa `serializable_classes => false`; cachear siempre arrays planos (`->toArray()`), nunca Modelos Eloquent.
4. **Integridad de datos:** Folios únicos (`MIA-YYMMDD-XXXX`), `idempotency_key` en pedidos, `DB::transaction` + `lockForUpdate` al descontar stock, notas internas separadas del cliente.
5. **Accesibilidad & Responsive:** WCAG 2.1 AA, áreas táctiles `>= 44px`, sin `overflow-x`, respetar `prefers-reduced-motion`.

## Comandos DAME (Tests y Auditoría Obligatorios en Cada Entrega)
- **Tests automáticos (obligatorio 100% verde):** `php artisan test`
- **Auditoría de estilo y arquitectura:** `vendor/bin/pint --test` + `.gemini/skills/laravel-master-architect.md`
- **Build producción:** `npm run build`
