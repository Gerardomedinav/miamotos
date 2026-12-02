<!DOCTYPE html>
<html lang="es-AR" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Mia Motorepuestos (@mia_motorepuestos.23) — Repuestos de motos Mayorista y Minorista en Argentina. Honda, Yamaha, Motomel, Zanella, Bajaj. Abierto Lun a Dom de 7:30 a 21:00 hs.')">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    {{-- Open Graph / WhatsApp / Instagram --}}
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:locale" content="es_AR">
    <meta property="og:site_name" content="Mia Motorepuestos">
    <meta property="og:title" content="@yield('title', 'Mia Motorepuestos | Mayorista y Minorista de Repuestos de Motos')">
    <meta property="og:description" content="@yield('meta_description', 'Repuestos originales y alternativos para motos. Venta Mayorista y Minorista. Abierto Lun a Dom de 7:30 a 21:00 hs. Pedidos por WhatsApp.')">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:image" content="@yield('og_image', asset('images/hero-poster.jpg'))">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'Mia Motorepuestos | Mayorista y Minorista')">
    <meta name="twitter:description" content="@yield('meta_description', 'Repuestos de motos Mayorista y Minorista. Abierto Lun a Dom de 7:30 a 21:00 hs.')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/hero-poster.jpg'))">

    <title>@yield('title', 'Mia Motorepuestos | Mayorista y Minorista')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    @stack('head')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@0,600;0,700;0,800;1,700;1,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="relative overflow-x-hidden bg-obsidian text-chrome-200 font-sans antialiased selection:bg-amber-500/30 selection:text-amber-200">
    {{-- Fondo Cósmico Fijo Detrás de Toda la Página (Silueta de Bailarina Árabe en Destellos de Estrellas) --}}
    <div class="pointer-events-none fixed inset-0 z-0 overflow-hidden bg-obsidian" aria-hidden="true">
        <video
            id="hero-bg-video"
            class="h-full w-full scale-110 object-cover object-[74%_center] sm:object-[68%_center] lg:object-center opacity-85 will-change-transform"
            autoplay
            loop
            muted
            playsinline
            preload="metadata"
            poster="{{ asset('images/hero-poster.jpg') }}"
        >
            <source src="{{ asset('media/mia-hero.webm') }}" type="video/webm">
        </video>
        <div id="parallax-nebula" class="absolute -inset-10 bg-[radial-gradient(circle_at_68%_45%,rgba(126,34,206,0.22),transparent_58%)] will-change-transform"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/45 to-[#050507]/85"></div>
        <canvas id="magic-sparkles-canvas" class="absolute inset-0 h-full w-full"></canvas>
    </div>

    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2 focus:rounded-lg focus:bg-amber-400 focus:text-black focus:font-semibold">
        Saltar al contenido principal
    </a>

    <div class="relative z-10">
        <livewire:store-header />

        <main id="main-content" class="min-h-screen">
            @yield('content')
        </main>

        <livewire:cart-drawer />

    {{-- Botón Flotante de WhatsApp Contextual --}}
    <a
        href="https://wa.me/5493704825728?text={{ rawurlencode('Hola Mia Motorepuestos! Estoy viendo la tienda web y necesito consultar por un repuesto.') }}"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Chatear por WhatsApp con Mia Motorepuestos"
        class="fixed bottom-5 right-4 z-30 inline-flex min-h-[48px] min-w-[48px] items-center gap-2.5 rounded-full border border-emerald-400/50 bg-emerald-600/95 px-3.5 py-3 text-sm font-bold text-white shadow-xl shadow-emerald-950/60 backdrop-blur-md transition hover:scale-105 hover:bg-emerald-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 sm:bottom-6 sm:right-6 sm:px-5"
    >
        <svg class="h-6 w-6 shrink-0 fill-current" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.188.109-1.922-.125-.453-.141-1.031-.328-1.766-.656-3.094-1.344-5.109-4.469-5.266-4.672-.156-.203-1.266-1.688-1.266-3.219s.797-2.281 1.078-2.594c.281-.313.609-.391.813-.391.203 0 .406 0 .578.016.188.016.438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.531-.156.188-.328.422-.469.563-.156.156-.313.328-.141.641.172.313.781 1.297 1.672 2.094 1.156 1.031 2.125 1.344 2.438 1.5.313.156.484.125.672-.078.188-.203.766-.891.969-1.203.203-.313.406-.266.688-.156.281.109 1.797.844 2.109 1s.516.234.594.359c.078.125.078.734-.172 1.438z"/>
        </svg>
        <span class="hidden sm:inline">WhatsApp Directo</span>
    </a>

        <footer id="contacto" class="border-t border-zinc-800/80 bg-graphite/90 backdrop-blur-md pt-14 pb-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 md:grid-cols-4">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl gold-metallic-gradient text-black font-display text-xl font-extrabold shadow-lg shadow-amber-500/20">
                            MM
                        </span>
                        <div>
                            <p class="font-display text-2xl font-extrabold tracking-wide uppercase text-white">
                                Mia <span class="gold-metallic-text">Motorepuestos</span>
                            </p>
                            <p class="text-xs text-chrome-400">Venta Mayorista y Minorista • @mia_motorepuestos.23</p>
                        </div>
                    </div>
                    <p class="mt-4 max-w-md text-sm leading-relaxed text-chrome-400">
                        Repuestos originales y alternativos de primera línea para Honda, Yamaha, Motomel, Zanella, Bajaj y más. Atención personalizada a talleres, revendedores y particulares.
                    </p>
                    <div class="mt-5 inline-flex items-center gap-2 rounded-full border border-zinc-700/70 bg-carbon/80 px-4 py-1.5 text-xs font-medium text-chrome-200">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        Abierto de Lunes a Domingo • 7:30 a 21:00 hs
                    </div>
                </div>

                <div>
                    <h3 class="font-display text-lg font-bold uppercase tracking-wider text-white">Líneas WhatsApp</h3>
                    <ul class="mt-4 space-y-3 text-sm">
                        <li>
                            <a href="https://wa.me/5493704825728" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-2 text-chrome-200 hover:text-amber-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 rounded">
                                <span class="text-emerald-400 font-semibold">Línea 1:</span> 3704-825728
                            </a>
                        </li>
                        <li>
                            <a href="https://wa.me/5493705454022" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-2 text-chrome-200 hover:text-amber-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 rounded">
                                <span class="text-emerald-400 font-semibold">Línea 2:</span> 3705-454022
                            </a>
                        </li>
                        <li>
                            <a href="https://instagram.com/mia_motorepuestos.23" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-2 text-chrome-200 hover:text-amber-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 rounded">
                                <span class="text-purple-400 font-semibold">Instagram:</span> @mia_motorepuestos.23
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-display text-lg font-bold uppercase tracking-wider text-white">Información</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-chrome-400">
                        <li><a href="#catalogo" class="hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 rounded">Catálogo de Repuestos</a></li>
                        <li><a href="#categorias" class="hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 rounded">Categorías Destacadas</a></li>
                        <li><a href="#mayoristas" class="hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 rounded">Talleres y Mayoristas</a></li>
                        <li><a href="{{ route('admin.login') }}" class="text-zinc-400 hover:text-amber-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 rounded">Acceso Admin</a></li>
                        <li><span class="text-zinc-500">Garantía y cambios con ticket de compra</span></li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-zinc-800/80 pt-6 text-xs text-zinc-500 sm:flex-row">
                <p>&copy; {{ date('Y') }} Mia Motorepuestos. Todos los derechos reservados.</p>
                <p>Dark Motorsport Luxury • Seguridad OWASP &amp; Accesibilidad WCAG 2.1 AA</p>
            </div>
        </div>
    </footer>

    @livewireScripts
    </div>
</body>
</html>
