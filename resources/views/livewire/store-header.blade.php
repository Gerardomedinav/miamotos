<header class="sticky top-0 z-40 border-b border-zinc-800/80 bg-obsidian/80 backdrop-blur-xl">
    {{-- Topbar --}}
    <div class="border-b border-zinc-800/60 bg-graphite/90 px-4 py-1.5 text-xs">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2 text-chrome-200">
                <span class="inline-block h-2 w-2 rounded-full {{ $this->isOpenNow ? 'bg-emerald-400 animate-pulse' : 'bg-amber-400' }}" aria-hidden="true"></span>
                <span>Abierto Lun a Dom | <strong class="text-white">7:30 a 21:00 hs</strong></span>
                <span class="hidden text-zinc-500 sm:inline">•</span>
                <span class="hidden text-chrome-400 sm:inline">WhatsApp: 3704-825728 / 3705-454022</span>
            </div>
            <div class="flex items-center gap-3 text-chrome-400">
                <a href="https://instagram.com/mia_motorepuestos.23" target="_blank" rel="noopener noreferrer"
                   class="hover:text-amber-300 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 rounded">
                    @mia_motorepuestos.23
                </a>
            </div>
        </div>
    </div>

    {{-- Navbar Principal --}}
    <nav aria-label="Navegación principal" class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
        <a href="#hero-section" class="flex items-center gap-3 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 rounded-lg">
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl gold-metallic-gradient text-black font-display text-xl font-extrabold shadow-md shadow-amber-500/20">
                MM
            </span>
            <div>
                <span class="block font-display italic text-xl font-extrabold uppercase tracking-wider leading-none">
                    <span class="mia-brand-title">Mia Moto</span> <span class="mia-brand-subtitle">Repuestos</span>
                </span>
                <span class="block text-[11px] uppercase tracking-widest text-chrome-400">Mayorista &amp; Minorista</span>
            </div>
        </a>

        {{-- Buscador instantáneo --}}
        <div class="order-3 w-full md:order-2 md:w-80 lg:w-96">
            <label for="navbar-quick-search" class="sr-only">Buscar repuesto o código OEM</label>
            <div class="relative">
                <input
                    id="navbar-quick-search"
                    type="search"
                    wire:model.live.debounce.300ms="quickSearch"
                    placeholder="Buscar repuesto, moto o código OEM..."
                    class="w-full rounded-xl border border-zinc-700/70 bg-carbon/90 py-2 pl-10 pr-4 text-sm text-white placeholder-zinc-500 focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-400/40"
                >
                <svg class="pointer-events-none absolute left-3 top-2.5 h-4 w-4 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </div>

        {{-- Switch Minorista / Mayorista + Carrito --}}
        <div class="order-2 flex items-center gap-2 sm:gap-3 md:order-3">
            <div role="group" aria-label="Modo de precios" class="inline-flex rounded-xl border border-zinc-700/70 bg-carbon p-1">
                <button
                    type="button"
                    wire:click="togglePricingMode('minorista')"
                    class="min-h-[36px] rounded-lg px-2.5 sm:px-3 py-1.5 text-[11px] sm:text-xs font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 {{ $pricingMode === 'minorista' ? 'bg-zinc-200 text-black shadow' : 'text-chrome-400 hover:text-white' }}"
                >
                    Minorista
                </button>
                <button
                    type="button"
                    wire:click="togglePricingMode('mayorista')"
                    class="min-h-[36px] rounded-lg px-2.5 sm:px-3 py-1.5 text-[11px] sm:text-xs font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 {{ $pricingMode === 'mayorista' ? 'gold-metallic-gradient text-black shadow shadow-amber-500/20' : 'text-chrome-400 hover:text-amber-300' }}"
                >
                    Mayorista
                </button>
            </div>

            <button
                type="button"
                wire:click="$dispatch('open-cart')"
                aria-label="Abrir carrito de compras ({{ $cartCount }} productos)"
                class="relative inline-flex min-h-[40px] items-center gap-2 rounded-xl border border-zinc-700/80 bg-carbon px-3 sm:px-3.5 py-2 text-sm font-semibold text-white hover:border-amber-400/60 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
            >
                <svg class="h-5 w-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <span class="hidden sm:inline">Carrito</span>
                <span
                    aria-live="polite"
                    class="inline-flex h-5 min-w-5 items-center justify-center rounded-full gold-metallic-gradient px-1.5 text-xs font-bold text-black"
                >
                    {{ $cartCount }}
                </span>
            </button>
        </div>
    </nav>
</header>
