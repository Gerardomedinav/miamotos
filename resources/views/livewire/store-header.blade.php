<header x-data="{ mobileSearch: false }" class="sticky top-0 z-40 border-b border-zinc-800/50 bg-obsidian/55 backdrop-blur-md">
    {{-- Topbar compacta --}}
    <div class="border-b border-zinc-800/40 bg-graphite/60 px-3 py-1 text-[11px] sm:px-4 sm:text-xs">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-2">
            <div class="flex items-center gap-1.5 text-chrome-200 truncate">
                <span class="inline-block h-1.5 w-1.5 shrink-0 rounded-full {{ $this->isOpenNow ? 'bg-emerald-400 animate-pulse' : 'bg-amber-400' }}" aria-hidden="true"></span>
                <span class="truncate">Lun a Dom | <strong class="text-white">7:30 a 21:00 hs</strong></span>
                <span class="hidden text-zinc-500 sm:inline">•</span>
                <span class="hidden text-chrome-400 sm:inline">WhatsApp: 3704-825728 / 3705-454022</span>
            </div>
            <a href="https://instagram.com/mia_motorepuestos.23" target="_blank" rel="noopener noreferrer"
               class="shrink-0 text-chrome-400 hover:text-amber-300 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 rounded">
                @mia_motorepuestos.23
            </a>
        </div>
    </div>

    {{-- Navbar Principal en 1 sola fila compacta --}}
    <nav aria-label="Navegación principal" class="mx-auto flex max-w-7xl items-center justify-between gap-2 px-3 py-2 sm:gap-4 sm:px-6 lg:px-8">
        <a href="#hero-section" class="flex shrink-0 items-center gap-2 sm:gap-3 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 rounded-lg">
            <span class="inline-flex h-8 w-8 sm:h-10 sm:w-10 items-center justify-center rounded-lg sm:rounded-xl gold-metallic-gradient text-black font-display text-base sm:text-xl font-extrabold shadow-md shadow-amber-500/20">
                MM
            </span>
            <div class="hidden xs:block sm:block">
                <span class="block font-display italic text-base sm:text-xl font-extrabold uppercase tracking-wider leading-none">
                    <span class="mia-brand-title">Mia Moto</span> <span class="mia-brand-subtitle">Repuestos</span>
                </span>
                <span class="hidden sm:block text-[11px] uppercase tracking-widest text-chrome-400">Mayorista &amp; Minorista</span>
            </div>
        </a>

        {{-- Buscador Desktop --}}
        <div class="hidden md:block md:w-80 lg:w-96">
            <label for="navbar-quick-search" class="sr-only">Buscar repuesto o código OEM</label>
            <div class="relative">
                <input
                    id="navbar-quick-search"
                    type="search"
                    wire:model.live.debounce.300ms="quickSearch"
                    placeholder="Buscar repuesto, moto o código OEM..."
                    class="w-full rounded-xl border border-zinc-700/70 bg-carbon/85 py-2 pl-10 pr-4 text-sm text-white placeholder-zinc-500 focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-400/40"
                >
                <svg class="pointer-events-none absolute left-3 top-2.5 h-4 w-4 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </div>

        {{-- Controles: Buscador móvil (toggle) + Switch Minorista/Mayorista + Carrito --}}
        <div class="flex items-center gap-1.5 sm:gap-3">
            <button
                type="button"
                x-on:click="mobileSearch = !mobileSearch"
                x-bind:aria-expanded="mobileSearch.toString()"
                aria-label="Mostrar buscador"
                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-zinc-700/70 bg-carbon/85 text-chrome-200 hover:border-amber-400/60 md:hidden focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </button>

            <div role="group" aria-label="Modo de precios" class="inline-flex rounded-lg sm:rounded-xl border border-zinc-700/70 bg-carbon/85 p-0.5 sm:p-1">
                <button
                    type="button"
                    wire:click="togglePricingMode('minorista')"
                    class="rounded-md sm:rounded-lg px-2 sm:px-3 py-1 sm:py-1.5 text-[11px] sm:text-xs font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 {{ $pricingMode === 'minorista' ? 'bg-zinc-200 text-black shadow' : 'text-chrome-400 hover:text-white' }}"
                >
                    Minorista
                </button>
                <button
                    type="button"
                    wire:click="togglePricingMode('mayorista')"
                    class="rounded-md sm:rounded-lg px-2 sm:px-3 py-1 sm:py-1.5 text-[11px] sm:text-xs font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 {{ $pricingMode === 'mayorista' ? 'gold-metallic-gradient text-black shadow shadow-amber-500/20' : 'text-chrome-400 hover:text-amber-300' }}"
                >
                    Mayorista
                </button>
            </div>

            <button
                type="button"
                wire:click="$dispatch('open-cart')"
                aria-label="Abrir carrito de compras ({{ $cartCount }} productos)"
                class="relative inline-flex h-9 sm:h-10 items-center gap-1.5 sm:gap-2 rounded-lg sm:rounded-xl border border-zinc-700/80 bg-carbon/85 px-2.5 sm:px-3.5 text-sm font-semibold text-white hover:border-amber-400/60 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
            >
                <svg class="h-4 w-4 sm:h-5 sm:w-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <span class="hidden sm:inline">Carrito</span>
                <span
                    aria-live="polite"
                    class="inline-flex h-5 min-w-5 items-center justify-center rounded-full gold-metallic-gradient px-1.5 text-[11px] font-bold text-black"
                >
                    {{ $cartCount }}
                </span>
            </button>
        </div>
    </nav>

    {{-- Buscador desplegable solo en móvil --}}
    <div x-show="mobileSearch" x-transition class="border-t border-zinc-800/60 px-3 py-2 md:hidden" style="display: none;">
        <label for="navbar-mobile-search" class="sr-only">Buscar repuesto o código OEM</label>
        <input
            id="navbar-mobile-search"
            type="search"
            wire:model.live.debounce.300ms="quickSearch"
            placeholder="Buscar repuesto, moto o código OEM..."
            class="w-full rounded-xl border border-zinc-700/70 bg-carbon/95 py-2 px-3.5 text-sm text-white placeholder-zinc-500 focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-400/40"
        >
    </div>
</header>
