<div
    x-data="{ open: @entangle('isOpen') }"
    x-on:keydown.escape.window="open = false"
    class="relative z-50"
>
    {{-- Backdrop --}}
    <div
        x-show="open"
        x-transition.opacity
        x-on:click="open = false"
        class="fixed inset-0 bg-black/75 backdrop-blur-sm"
        aria-hidden="true"
        style="display: none;"
    ></div>

    {{-- Drawer Panel --}}
    <aside
        x-show="open"
        x-transition:enter="transform transition ease-out duration-300"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transform transition ease-in duration-200"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        role="dialog"
        aria-modal="true"
        aria-label="Carrito de compras"
        class="fixed inset-y-0 right-0 flex w-full max-w-md flex-col border-l border-zinc-800 bg-graphite shadow-2xl"
        style="display: none;"
    >
        <div class="flex items-center justify-between border-b border-zinc-800 px-6 py-4">
            <div>
                <h2 class="font-display text-2xl font-extrabold uppercase tracking-wide text-white">
                    Tu Pedido <span class="gold-metallic-text">Mia</span>
                </h2>
                <p class="text-xs text-chrome-400">Lista aplicada: <strong class="uppercase text-amber-300">{{ $pricingMode }}</strong></p>
            </div>
            <button
                type="button"
                x-on:click="open = false"
                aria-label="Cerrar carrito"
                class="rounded-lg border border-zinc-700 p-2 text-chrome-400 hover:border-amber-400 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
            >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto px-6 py-5 space-y-4" aria-live="polite">
            @forelse($items as $item)
                <div wire:key="cart-item-{{ $item['product_id'] }}" class="rounded-xl border border-zinc-800 bg-carbon p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-amber-400">{{ $item['sku'] }}</p>
                            <h3 class="font-semibold text-sm text-white">{{ $item['name'] }}</h3>
                            <p class="mt-1 text-xs text-chrome-400">
                                ${{ number_format($item['unit_price'], 0, ',', '.') }} c/u
                                @if($item['is_wholesale_applied'])
                                    <span class="ml-1 rounded bg-emerald-500/20 px-1.5 py-0.5 text-[10px] font-semibold text-emerald-300">Mayorista</span>
                                @endif
                            </p>
                        </div>
                        <button
                            type="button"
                            wire:click="removeItem({{ $item['product_id'] }})"
                            aria-label="Eliminar {{ $item['name'] }}"
                            class="text-xs text-zinc-500 hover:text-rose-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 rounded px-1"
                        >
                            Quitar
                        </button>
                    </div>

                    <div class="mt-3 flex items-center justify-between">
                        <div class="inline-flex items-center rounded-lg border border-zinc-700 bg-obsidian">
                            <button type="button" wire:click="updateQuantity({{ $item['product_id'] }}, -1)"
                                    aria-label="Disminuir cantidad"
                                    class="px-3 py-1 text-sm font-bold text-chrome-200 hover:text-amber-300">-</button>
                            <span class="px-3 py-1 text-sm font-semibold text-white">{{ $item['quantity'] }}</span>
                            <button type="button" wire:click="updateQuantity({{ $item['product_id'] }}, 1)"
                                    aria-label="Aumentar cantidad"
                                    class="px-3 py-1 text-sm font-bold text-chrome-200 hover:text-amber-300">+</button>
                        </div>
                        <span class="font-display text-lg font-bold text-white">
                            ${{ number_format($item['line_total'], 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="py-16 text-center">
                    <p class="font-display text-xl font-bold uppercase text-white">Tu carrito está vacío</p>
                    <p class="mt-2 text-sm text-chrome-400">Agregá repuestos desde el catálogo para armar tu pedido rápido por WhatsApp.</p>
                </div>
            @endforelse
        </div>

        @if(!empty($items))
            <div class="border-t border-zinc-800 bg-obsidian/90 px-6 py-5 space-y-4">
                <div>
                    <label for="cart-customer-name" class="block text-xs font-semibold uppercase tracking-wider text-chrome-400">Tu Nombre o Taller (opcional)</label>
                    <input id="cart-customer-name" type="text" wire:model="customerName" placeholder="Ej: Taller El Rayo"
                           class="mt-1.5 w-full rounded-xl border border-zinc-700 bg-carbon px-3.5 py-2 text-sm text-white placeholder-zinc-500 focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-400/40">
                </div>

                <div>
                    <span class="block text-xs font-semibold uppercase tracking-wider text-chrome-400">Elegí Línea de WhatsApp</span>
                    <div class="mt-1.5 grid grid-cols-2 gap-2">
                        <label class="cursor-pointer rounded-xl border p-2.5 text-center text-xs font-semibold transition {{ $selectedLine === 'line1' ? 'border-amber-400 bg-amber-500/10 text-amber-300' : 'border-zinc-700 bg-carbon text-chrome-400' }}">
                            <input type="radio" wire:model.live="selectedLine" value="line1" class="sr-only">
                            Línea 1: 3704-825728
                        </label>
                        <label class="cursor-pointer rounded-xl border p-2.5 text-center text-xs font-semibold transition {{ $selectedLine === 'line2' ? 'border-amber-400 bg-amber-500/10 text-amber-300' : 'border-zinc-700 bg-carbon text-chrome-400' }}">
                            <input type="radio" wire:model.live="selectedLine" value="line2" class="sr-only">
                            Línea 2: 3705-454022
                        </label>
                    </div>
                </div>

                <div class="space-y-1.5 border-t border-zinc-800 pt-3">
                    <div class="flex items-center justify-between text-xs text-chrome-400">
                        <span>Subtotal</span>
                        <span>${{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    @if($taxEnabled && $taxAmount > 0)
                        <div class="flex items-center justify-between text-xs text-chrome-400">
                            <span>{{ $taxLabel }}</span>
                            <span>${{ number_format($taxAmount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="flex items-center justify-between pt-1">
                        <span class="text-sm font-semibold text-white">Total estimado</span>
                        <span class="font-display text-3xl font-extrabold gold-metallic-text">
                            ${{ number_format($total, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                @if($rateLimitError)
                    <p class="text-xs font-medium text-rose-400">{{ $rateLimitError }}</p>
                @endif

                @if($stockError)
                    <p class="text-xs font-medium text-rose-400">{{ $stockError }}</p>
                @endif

                <div class="space-y-2">
                    <button
                        type="button"
                        wire:click="checkoutWhatsApp"
                        class="flex w-full items-center justify-center gap-2 rounded-xl gold-metallic-gradient px-5 py-3 text-sm font-extrabold uppercase tracking-wide text-black shadow-lg shadow-amber-500/20 hover:brightness-110 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
                    >
                        Generar Pedido por WhatsApp
                    </button>

                    @if($whatsappUrl)
                        <a
                            href="{{ $whatsappUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="flex w-full items-center justify-center gap-2 rounded-xl border border-emerald-500/50 bg-emerald-500/15 px-5 py-3 text-sm font-bold text-emerald-300 hover:bg-emerald-500/25 transition"
                        >
                            Abrir WhatsApp y Enviar Pedido &rarr;
                        </a>
                    @endif

                    <button type="button" wire:click="clearCart" class="w-full py-1.5 text-xs text-zinc-500 hover:text-zinc-300">
                        Vaciar carrito
                    </button>
                </div>
            </div>
        @endif
    </aside>
</div>
