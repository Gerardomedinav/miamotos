<laravel-boost-guidelines>
# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.
</laravel-boost-guidelines>

## Responsive Design & Multi-Device Standards (Obligatorio)

Toda vista, componente Livewire y sección de **Mia Motorepuestos** debe ser 100% responsiva para todo tipo de dispositivos:
- **Breakpoints y Layout Mobile-First:**
  - **Móviles pequeños (`320px–639px`):** Layout en columna única, sin scroll horizontal (`overflow-x-hidden`), tipografía fluida (`text-4xl` en Hero, textos legibles `>= 14px`), botones CTAs de ancho completo en móvil (`w-full sm:w-auto`) y filtros del catálogo colapsables en móvil para priorizar los productos.
  - **Tablets (`640px–1023px`, `sm:` / `md:`):** Grillas de 2 columnas (`sm:grid-cols-2`), barra de búsqueda integrada en una fila limpia y drawer del carrito adaptado (`max-w-md w-full`).
  - **Desktop y Pantallas Grandes (`1024px+`, `lg:` / `xl:` / `2xl:`):** Grillas de 3-4 columnas (`lg:grid-cols-4`, `xl:grid-cols-3`), filtros laterales visibles permanentemente (`lg:block`) y contenedor centrado `max-w-7xl`.
- **Interacción Táctil y Video/Parallax:**
  - Áreas táctiles mínimas de `44x44px` en botones, enlaces y controles de carrito.
  - El video de fondo `.webm`, el `<canvas>` de destellos y el parallax GSAP deben usar `100dvh`/`inset-0` con `object-cover` para adaptarse sin deformarse tanto en pantallas verticales (celular) como horizontales (desktop/TV), respetando siempre `prefers-reduced-motion: reduce`.
