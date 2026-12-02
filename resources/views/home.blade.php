@extends('layouts.app')

@push('head')
@php
    $storeSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'AutoPartsStore',
        'name' => 'Mia Motorepuestos',
        'alternateName' => '@mia_motorepuestos.23',
        'url' => url('/'),
        'image' => asset('images/hero-poster.jpg'),
        'description' => 'Tienda de repuestos de motos con venta Mayorista y Minorista. Repuestos originales y alternativos para Honda, Yamaha, Motomel, Zanella y Bajaj.',
        'priceRange' => '$$',
        'currenciesAccepted' => 'ARS',
        'openingHours' => 'Mo-Su 07:30-21:00',
        'telephone' => '+54-9-370-482-5728',
        'sameAs' => [
            'https://instagram.com/mia_motorepuestos.23',
        ],
        'contactPoint' => [
            [
                '@type' => 'ContactPoint',
                'telephone' => '+54-9-370-482-5728',
                'contactType' => 'sales',
                'availableLanguage' => 'Spanish',
            ],
            [
                '@type' => 'ContactPoint',
                'telephone' => '+54-9-370-545-4022',
                'contactType' => 'sales',
                'availableLanguage' => 'Spanish',
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($storeSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@endpush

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

                <p class="mt-3 font-display text-lg font-bold uppercase tracking-wider text-amber-300 sm:text-xl">
                    Tu moto en marcha, todos los días.
                </p>

                <p class="mt-2.5 text-sm leading-relaxed text-chrome-200 sm:text-lg">
                    Potencia, precisión y stock real para tu moto. Venta <strong class="text-white">Mayorista y Minorista</strong> con los mejores precios del mercado, de <strong class="text-amber-300">Lunes a Domingo de 7:30 a 21:00 hs</strong>.
                </p>

                {{-- Buscador Protagonista en el Hero --}}
                <form
                    x-data="{ heroQuery: '' }"
                    x-on:submit.prevent="$dispatch('quick-search-updated', { term: heroQuery }); document.getElementById('catalogo')?.scrollIntoView({ behavior: 'smooth' })"
                    class="mt-6 flex flex-col gap-2.5 sm:flex-row sm:items-center"
                    role="search"
                    aria-label="Buscador principal de repuestos"
                >
                    <div class="relative flex-1">
                        <label for="hero-search-input" class="sr-only">Buscá por repuesto, moto o código OEM</label>
                        <input
                            id="hero-search-input"
                            type="search"
                            x-model="heroQuery"
                            placeholder="Ej: Kit cilindro Wave 110, cadena 428H, Motul..."
                            class="min-h-[48px] w-full rounded-xl border border-zinc-600/80 bg-obsidian/85 py-3 pl-11 pr-4 text-sm text-white placeholder-zinc-400 backdrop-blur-md focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-400/50"
                        >
                        <svg class="pointer-events-none absolute left-3.5 top-3.5 h-5 w-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <button
                        type="submit"
                        class="min-h-[48px] shrink-0 rounded-xl gold-metallic-gradient px-6 py-3 text-sm font-extrabold uppercase tracking-wider text-black shadow-lg shadow-amber-500/25 hover:brightness-110 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
                    >
                        Buscar Repuesto
                    </button>
                </form>

                {{-- Accesos rápidos por Marca / Cilindrada / Categoría --}}
                <div class="mt-4 flex flex-wrap items-center gap-2" aria-label="Accesos rápidos de búsqueda">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-chrome-400">Rápido:</span>
                    <button type="button" x-data x-on:click="$dispatch('quick-brand', { brandSlug: 'honda' }); document.getElementById('catalogo')?.scrollIntoView({ behavior: 'smooth' })"
                            class="min-h-[34px] rounded-lg border border-zinc-700/80 bg-black/60 px-3 py-1 text-xs font-semibold text-chrome-200 backdrop-blur hover:border-amber-400 hover:text-amber-300 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400">
                        Honda
                    </button>
                    <button type="button" x-data x-on:click="$dispatch('quick-brand', { brandSlug: 'yamaha' }); document.getElementById('catalogo')?.scrollIntoView({ behavior: 'smooth' })"
                            class="min-h-[34px] rounded-lg border border-zinc-700/80 bg-black/60 px-3 py-1 text-xs font-semibold text-chrome-200 backdrop-blur hover:border-amber-400 hover:text-amber-300 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400">
                        Yamaha
                    </button>
                    <button type="button" x-data x-on:click="$dispatch('quick-cc', { cc: 110 }); document.getElementById('catalogo')?.scrollIntoView({ behavior: 'smooth' })"
                            class="min-h-[34px] rounded-lg border border-zinc-700/80 bg-black/60 px-3 py-1 text-xs font-semibold text-chrome-200 backdrop-blur hover:border-amber-400 hover:text-amber-300 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400">
                        110cc
                    </button>
                    <button type="button" x-data x-on:click="$dispatch('quick-cc', { cc: 150 }); document.getElementById('catalogo')?.scrollIntoView({ behavior: 'smooth' })"
                            class="min-h-[34px] rounded-lg border border-zinc-700/80 bg-black/60 px-3 py-1 text-xs font-semibold text-chrome-200 backdrop-blur hover:border-amber-400 hover:text-amber-300 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400">
                        150cc
                    </button>
                    @if(!empty($categories[0]))
                        <button type="button" x-data x-on:click="$dispatch('select-category', { categoryId: {{ $categories[0]['id'] }} }); document.getElementById('catalogo')?.scrollIntoView({ behavior: 'smooth' })"
                                class="min-h-[34px] rounded-lg border border-amber-500/40 bg-amber-500/10 px-3 py-1 text-xs font-semibold text-amber-300 backdrop-blur hover:bg-amber-500/20 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400">
                            {{ $categories[0]['name'] }}
                        </button>
                    @endif
                </div>

                <div class="mt-6 flex flex-col gap-3 sm:mt-7 sm:flex-row sm:flex-wrap sm:items-center sm:gap-4">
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

    {{-- 2. CATEGORÍAS DESTACADAS (Compacta/Desplegable en móvil, Grilla GSAP en tablet/desktop) --}}
    <section id="categorias" x-data="{ openCats: false }" class="mx-auto max-w-7xl px-4 py-10 sm:py-16 sm:px-6 lg:px-8" aria-labelledby="categories-heading">
        <div class="mb-6 flex items-end justify-between sm:mb-10">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-amber-400">Especialistas en 2 Ruedas</p>
                <h2 id="categories-heading" class="mt-1.5 font-display text-3xl font-extrabold uppercase tracking-wide text-white sm:mt-2 sm:text-4xl">
                    Categorías <span class="gold-metallic-text">Destacadas</span>
                </h2>
            </div>
            <a href="#catalogo" class="hidden sm:inline text-xs font-semibold uppercase tracking-wider text-chrome-400 hover:text-amber-300">Ver todo &rarr;</a>
        </div>

        {{-- Lista desplegable compacta en móvil (< 640px) --}}
        <div class="sm:hidden">
            <button
                type="button"
                x-on:click="openCats = !openCats"
                x-bind:aria-expanded="openCats.toString()"
                class="chrome-surface flex min-h-[46px] w-full items-center justify-between rounded-xl px-4 py-3 text-sm font-bold text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
            >
                <span>Explorar {{ count($categories) }} Categorías de Repuestos</span>
                <span class="text-xs font-semibold text-amber-300" x-text="openCats ? 'Ocultar ▲' : 'Desplegar ▼'"></span>
            </button>

            <div x-show="openCats" x-transition class="mt-2.5 space-y-2" style="display: none;">
                @foreach($categories as $category)
                    <a
                        href="#catalogo"
                        x-on:click="openCats = false; $dispatch('select-category', { categoryId: {{ $category['id'] }} })"
                        class="chrome-surface flex min-h-[44px] items-center justify-between rounded-xl px-4 py-2.5 text-sm font-semibold text-white hover:text-amber-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
                    >
                        <span>{{ $category['name'] }}</span>
                        <span class="text-xs text-amber-400">Ver &rarr;</span>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Grilla completa en Tablet y Desktop --}}
        <div class="hidden gap-4 sm:grid sm:grid-cols-2 lg:grid-cols-4">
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
