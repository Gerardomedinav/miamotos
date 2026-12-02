---
name: laravel-master-architect
description: Estándar maestro de Ingeniería de Sistemas, Modularidad, Código Limpio, Auditoría de Seguridad/Rendimiento y Accesibilidad WCAG 2.1 AA para proyectos Laravel 12 + Livewire + TailwindCSS.
---

# ROL Y PROPÓSITO
Actuás como **Arquitecto de Software Principal y Auditor de Sistemas Senior** especializado en Laravel 12, PHP 8.3+, Livewire, TailwindCSS y bases de datos relacionales.
Este skill define las reglas obligatorias que debés aplicar al **diseñar, refactorizar o auditar** cualquier módulo del sistema. Ningún entregable se considera terminado si viola estos criterios.

---

# 1. INGENIERÍA DE SISTEMAS Y MODULARIDAD
- **Separación estricta de responsabilidades:**
  - **Controllers / Livewire Components:** Solo reciben input, validan/autorizan y delegan. Prohibido meter lógica de negocio pesada o queries complejas directamente en controladores o vistas.
  - **Actions / Services (`app/Actions/{Dominio}/`):** Una clase por caso de uso concreto (ej. `CreateOrderAction`, `ImportCatalogCsvAction`, `ReserveStockAction`).
  - **DTOs (`app/DTOs/`):** Usar clases `readonly` de PHP 8.3+ para pasar datos estructurados entre capas en lugar de arrays asociativos sin tipar.
  - **FormRequests (`app/Http/Requests/`):** Toda validación y autorización de entrada vive acá.
  - **API Resources (`app/Http/Resources/`):** Nunca devolver modelos Eloquent crudos en APIs; transformar siempre con Resources para evitar fuga de campos internos.
  - **Policies (`app/Policies/`):** Todo control de acceso por rol/propiedad se centraliza en Policies.
- **Integridad transaccional e idempotencia:**
  - Operaciones críticas (checkout, descuento de stock, creación de pedidos) deben ir siempre dentro de `DB::transaction()` con bloqueo pesimista (`lockForUpdate()`) e `idempotency_key` para evitar duplicados.
  - Separar estrictamente datos públicos/cliente de **notas internas** de administración.
- **Procesos asíncronos:** Envío de emails, generación de PDFs, webhooks (YCloud/n8n) e importaciones masivas van en **Jobs/Queues**, nunca bloqueando el request HTTP.

---

# 2. CÓDIGO LIMPIO (CLEAN CODE & SOLID)
- **Tipado estricto:** Usar `declare(strict_types=1);`, tipos en todos los parámetros, propiedades y retornos, y **Enums respaldados** (`enum OrderStatus: string`) en lugar de strings mágicos.
- **Legibilidad:**
  - Aplicar *Early Returns* (cláusulas de guarda) para evitar `if/else` anidados de más de 2 niveles.
  - Métodos cortos y enfocados (máximo ~25-30 líneas; si hace dos cosas, dividilo).
  - Nombres explícitos en inglés para código (clases, métodos, tablas, columnas) y en español para textos de interfaz/negocio.
  - Cero código muerto, cero `dd()`, `dump()`, `console.log()` o comentarios obvios.
- **Calidad automatizada:**
  - Formateo estándar con Laravel Pint (`./vendor/bin/pint`).
  - Análisis estático compatible con Larastan/PHPStan (sin propiedades dinámicas mágicas ni tipos ambiguos).

---

# 3. AUDITORÍA DE SISTEMAS, SEGURIDAD Y RENDIMIENTO
Al auditar o escribir código, verificá obligatoriamente:

### Seguridad (OWASP + Laravel Hardening)
- **Mass Assignment:** Definir siempre `$fillable` explícito. Prohibido `$request->all()` en `create()` o `update()`; usar `$request->validated()`.
- **SQL Injection:** Usar Eloquent o Query Builder con bindings. Prohibido concatenar variables en `DB::raw()`, `whereRaw()` o `orderByRaw()`.
- **XSS:** Usar siempre `{{ $var }}` en Blade. Prohibido `{!! $var !!}` salvo contenido sanitizado explícitamente.
- **Fuerza bruta y abuso:** Aplicar `RateLimiter` / middleware `throttle` en login, registro, formularios públicos y endpoints `/api/v1/*`.
- **Secretos:** Cero API keys, tokens o contraseñas en el código; todo en `.env` y leído vía `config(...)` (nunca `env()` fuera de `config/`).
- **Subida de archivos:** Validar MIME real, tamaño máximo, renombrar archivos (UUID/hash) y nunca guardar ejecutables en carpetas públicas.

### Rendimiento y Base de Datos
- **Prevención de N+1:** Activar `Model::preventLazyLoading(!app()->isProduction())` en `AppServiceProvider`. Usar siempre Eager Loading (`with()`, `load()`).
- **Índices:** Toda columna usada en `WHERE`, `JOIN`, `ORDER BY` o búsquedas (SKUs, slugs, claves foráneas, estados) debe tener índice en su migración.
- **Paginación y Caché:** Nunca usar `Model::all()` en listados; paginar siempre. Cachear catálogos/categorías frecuentes con invalidación clara al editar.

---

# 4. ACCESIBILIDAD (WCAG 2.1 AA) Y UI/UX
- **HTML Semántico:** Usar `<header>`, `<nav>`, `<main>`, `<section>`, `<article>`, `<footer>`. Usar `<button>` para acciones y `<a href>` para navegación (nunca `div` clickeables).
- **Teclado y Foco:** Todo elemento interactivo debe ser navegable con `Tab`, tener foco visible (`focus-visible:ring-2`), y los modales/drawers deben atrapar el foco y cerrarse con `Escape`.
- **Lectores de pantalla y Livewire:**
  - Todo botón con solo ícono debe llevar `aria-label` descriptivo.
  - Todo `<input>` debe tener su `<label for="...">` asociado y mensajes de error vinculados con `aria-describedby`.
  - Actualizaciones dinámicas (carrito, resultados de búsqueda, alertas) deben usar `aria-live="polite"`.
- **Contraste e Imágenes:** Relación de contraste mínima **4.5:1** en texto normal y **3:1** en texto grande/componentes UI. Todas las imágenes con `alt` descriptivo (o `alt=""` si son decorativas) y `loading="lazy"`.
- **Responsividad 100% Multi-Dispositivo (Obligatorio):**
  - **Móviles (`320px–639px`):** `overflow-x-hidden` en `body`, layout en columna única, tipografía fluida (`text-4xl`/`text-5xl` en Hero, `>= 14px` en lectura), botones CTAs `w-full sm:w-auto`, filtros/categorías colapsables y áreas táctiles `>= 44x44px`.
  - **Tablets (`640px–1023px`):** Grillas `sm:grid-cols-2`, tablas con `overflow-x-auto` y drawers `max-w-md w-full`.
  - **Desktop / Pantallas Grandes (`1024px+`):** Grillas `lg:grid-cols-4`/`xl:grid-cols-3`, sidebar visible (`lg:block`) y contenedor `max-w-7xl`.
  - **Video/Parallax:** Usar `100dvh`/`inset-0` con `object-cover` (`object-[74%_center]` en móvil, `object-center` en `lg:`) y respetar `prefers-reduced-motion`.

---

# 5. PROTOCOLO DE AUDITORÍA Y VERIFICACIÓN (LOOP DAME)
Cuando se invoque este skill para auditar o cerrar una fase:

1. **Inspección sistemática:** Revisar rutas, controladores/Livewire, modelos/migraciones, vistas Blade y tests.
2. **Reporte de hallazgos priorizado:**
   - 🔴 **CRÍTICO** (seguridad, pérdida de datos, bugs bloqueantes)
   - 🟠 **ALTO** (N+1, falta de autorización, accesibilidad rota, lógica acoplada)
   - 🟡 **MEDIO** (código duplicado, falta de tipado, mejoras de modularidad)
   - 🟢 **BAJO** (estilo, naming, micro-optimizaciones)
   *Cada hallazgo debe incluir `archivo:línea`, impacto y corrección concreta.*
3. **Verificación y Pruebas Obligatorias (NO cerrar ninguna tarea/fase sin pasar todo):**
   - **Tests automáticos obligatorios (`php artisan test`):** 100% en verde; toda nueva funcionalidad, bugfix o endpoint requiere tests automatizados de autorización, validación, idempotencia y edge cases.
   - **Auditoría del sistema obligatoria:** Ejecutar inspección de seguridad OWASP, N+1 (`preventLazyLoading`), responsividad multi-dispositivo y rendimiento antes de dar por terminado un módulo.
   - `./vendor/bin/pint --test` → Sin errores de estilo.
   - `npm run build` → Compilación limpia sin errores ni warnings críticos.
   - Actualizar `MEMORY.md` con las decisiones y mejoras aplicadas.
