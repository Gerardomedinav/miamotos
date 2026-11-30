@extends('layouts.app')

@section('content')
    {{-- 1. HERO SECTION CINEMÁTICO (Transparente sobre la bailarina cósmica de fondo) --}}
    <section id="hero-section" class="relative flex min-h-[82dvh] sm:min-h-[88dvh] items-center overflow-hidden">
        <div id="hero-content" class="relative z-10 mx-auto w-full max-w-7xl px-4 py-14 sm:px-6 sm:py-20 lg:px-8 will-change-transform">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 rounded-full border border-amber-400/40 bg-black/60 px-3.5 py-1.5 text-[11px] sm:text-xs font-semibold text-amber-300 backdrop-blur-md">
                    <span class="h-2 w-2 shrink-0 rounded-full bg-amber-400"></span>
                    <span>+18.4K seguidores en Instagram • @mia_motorepuestos.23</span>
                </div>

                <h1 class="mt-5 font-display italic font-extrabold uppercase leading-[0.9] tracking-tight text-5xl sm:text-7xl lg:text-8xl">
                    <span class="block mia-brand-title">Mia Moto</span>
                    <span class="block mia-brand-subtitle">Repuestos</span>
                </h1>

                <p class="mt-4 text-sm leading-relaxed text-chrome-200 sm:mt-5 sm:text-lg">
                    Potencia, precisión y stock real para tu moto. Venta <strong class="text-white">Mayorista y Minorista</strong> con los mejores precios del mercado, de <strong class="text-amber-300">Lunes a Domingo de 7:30 a 21:00 hs</strong>.
                </p>

                <div class="mt-7 flex flex-col gap-3 sm:mt-8 sm:flex-row sm:flex-wrap sm:items-center sm:gap-4">
                    <a href="#catalogo"
                       class="inline-flex min-h-[44px] w-full items-center justify-center rounded-xl gold-metallic-gradient px-7 py-3.5 text-sm font-extrabold uppercase tracking-wider text-black shadow-xl shadow-amber-500/25 hover:brightness-110 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 sm:w-auto">
                        Explorar Catálogo
                    </a>

                    <a href="https://wa.me/5493704825728?text={{ rawurlencode('Hola Mia Motorepuestos! Quiero consultar por un repuesto.') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-xl border border-emerald-400/50 bg-emerald-500/15 px-6 py-3.5 text-sm font-bold text-emerald-200 backdrop-blur-md hover:bg-emerald-500/25 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 sm:w-auto">
                        Pedir por WhatsApp
                    </a>
                </div>

                {{-- Control Accesible WCAG 2.1 AA para Fondo Animado --}}
                <div class="mt-8">
                    <button
                        id="toggle-bg-motion"
                        type="button"
                        aria-pressed="false"
                        class="inline-flex items-center gap-2 rounded-lg border border-zinc-700/80 bg-black/60 px-3.5 py-1.5 text-xs font-medium text-chrome-200 backdrop-blur hover:border-amber-400/60 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
                    >
                        <span class="h-1.5 w-1.5 rounded-full bg-amber-400" aria-hidden="true"></span>
                        <span data-motion-label>Pausar fondo animado</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. CATEGORÍAS DESTACADAS (GSAP Scroll Reveal) --}}
    <section id="categorias" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8" aria-labelledby="categories-heading">
        <div class="mb-10 flex items-end justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-amber-400">Especialistas en 2 Ruedas</p>
                <h2 id="categories-heading" class="mt-2 font-display text-3xl font-extrabold uppercase tracking-wide text-white sm:text-4xl">
                    Categorías <span class="gold-metallic-text">Destacadas</span>
                </h2>
            </div>
            <a href="#catalogo" class="text-xs font-semibold uppercase tracking-wider text-chrome-400 hover:text-amber-300">Ver todo &rarr;</a>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($categories as $category)
                <a
                    href="#catalogo"
                    x-data
                    x-on:click="$dispatch('select-category', { categoryId: {{ $category['id'] }} })"
                    class="gsap-reveal chrome-surface group relative overflow-hidden rounded-2xl p-6 transition duration-300 hover:-translate-y-1 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
                >
                    <div class="pointer-events-none absolute -right-6 -top-6 h-24 w-24 rounded-full bg-amber-500/10 blur-xl transition group-hover:bg-amber-400/20" aria-hidden="true"></div>
                    <h3 class="font-display text-xl font-bold uppercase tracking-wide text-white group-hover:text-amber-300 transition">
                        {{ $category['name'] }}
                    </h3>
                    <p class="mt-2 text-xs leading-relaxed text-chrome-400">
                        {{ $category['description'] }}
                    </p>
                    <span class="mt-4 inline-flex items-center text-xs font-bold uppercase tracking-wider text-amber-400">
                        Explorar &rarr;
                    </span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- 3. CATÁLOGO REACTIVO + BUSCADOR POR MOTO --}}
    <livewire:catalog-explorer />

    {{-- 4. SECCIÓN EXCLUSIVA TALLERES Y REVENDEDORES (MAYORISTAS) --}}
    <section id="mayoristas" class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8" aria-labelledby="wholesale-heading">
        <div class="relative overflow-hidden rounded-3xl border border-amber-500/35 bg-gradient-to-br from-carbon via-obsidian to-purple-950/30 p-8 sm:p-12 shadow-2xl">
            <div class="pointer-events-none absolute -right-16 -bottom-16 h-64 w-64 rounded-full bg-amber-500/10 blur-3xl" aria-hidden="true"></div>

            <div class="relative z-10 grid gap-8 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-8">
                    <span class="inline-flex items-center rounded-full border border-amber-400/40 bg-amber-400/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-amber-300">
                        Programa VIP Gremio
                    </span>
                    <h2 id="wholesale-heading" class="mt-4 font-display text-3xl font-extrabold uppercase tracking-wide text-white sm:text-4xl">
                        ¿Tenés Taller Mecánico o <span class="gold-metallic-text">Revendés Repuestos?</span>
                    </h2>
                    <p class="mt-3 max-w-2xl text-sm leading-relaxed text-chrome-200 sm:text-base">
                        Accedé a nuestra lista mayorista con descuentos reales por volumen, prioridad de stock en repuestos de alta rotación (110cc, 125cc, 150cc y 200cc) y despacho rápido todos los días de la semana.
                    </p>
                </div>

                <div class="flex flex-col gap-3 lg:col-span-4 lg:items-end">
                    <a href="https://wa.me/5493705454022?text={{ rawurlencode('Hola Mia Motorepuestos! Soy taller/revendedor y quiero solicitar la lista Mayorista.') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex w-full items-center justify-center rounded-xl gold-metallic-gradient px-6 py-3.5 text-center text-sm font-extrabold uppercase tracking-wider text-black shadow-lg shadow-amber-500/20 hover:brightness-110 transition lg:w-auto">
                        Solicitar Lista Mayorista
                    </a>
                    <span class="text-xs text-chrome-400">Atención directa: 3705-454022 / 3704-825728</span>
                </div>
            </div>
        </div>
    </section>
@endsection
