<section id="catalogo" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8" aria-labelledby="catalog-heading">
    <div class="mb-10 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
            <span class="inline-flex items-center gap-2 rounded-full border border-amber-500/30 bg-amber-500/10 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-amber-300">
                Buscador Inteligente por Moto
            </span>
            <h2 id="catalog-heading" class="mt-3 font-display text-3xl font-extrabold uppercase tracking-wide text-white sm:text-4xl">
                Catálogo de <span class="gold-metallic-text">Repuestos</span>
            </h2>
            <p class="mt-1 text-sm text-chrome-400">
                Mostrando precios en modo <strong class="text-amber-300 uppercase">{{ $pricingMode }}</strong>. Filtrá por tu moto o código OEM.
            </p>
        </div>

        @if($search || $categoryId || $brandId || $bikeModelId || $displacementCc || $quality || $maxPrice || $onlyInStock)
            <button
                type="button"
                wire:click="clearFilters"
                class="self-start rounded-xl border border-zinc-700 bg-carbon px-4 py-2 text-xs font-semibold text-chrome-200 hover:border-amber-400 hover:text-amber-300 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
            >
                Limpiar filtros
            </button>
        @endif
    </div>

    {{-- Buscador en Cascada por Moto --}}
    <div class="chrome-surface mb-10 rounded-2xl p-5 shadow-2xl">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <label for="bike-brand" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-chrome-400">1. Marca de Moto</label>
                <select id="bike-brand" wire:model.live="brandId"
                        class="w-full rounded-xl border border-zinc-700 bg-obsidian px-3.5 py-2.5 text-sm text-white focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-400/40">
                    <option value="">Todas las marcas</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand['id'] }}">{{ $brand['name'] }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="bike-model" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-chrome-400">2. Modelo</label>
                <select id="bike-model" wire:model.live="bikeModelId"
                        class="w-full rounded-xl border border-zinc-700 bg-obsidian px-3.5 py-2.5 text-sm text-white focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-400/40">
                    <option value="">Todos los modelos</option>
                    @foreach($bikeModels as $model)
                        <option value="{{ $model->id }}">{{ $model->brand->name }} {{ $model->name }} ({{ $model->displacement_cc }}cc)</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="bike-cc" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-chrome-400">3. Cilindrada</label>
                <select id="bike-cc" wire:model.live="displacementCc"
                        class="w-full rounded-xl border border-zinc-700 bg-obsidian px-3.5 py-2.5 text-sm text-white focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-400/40">
                    <option value="">Todas las cilindradas</option>
                    @foreach($displacements as $cc)
                        <option value="{{ $cc }}">{{ $cc }} cc</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="catalog-search" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-chrome-400">4. Repuesto o Código OEM</label>
                <input id="catalog-search" type="search" wire:model.live.debounce.300ms="search"
                       placeholder="Ej: 12100-KWW, Motul, cadena..."
                       class="w-full rounded-xl border border-zinc-700 bg-obsidian px-3.5 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-400/40">
            </div>
        </div>
    </div>

    <div class="grid gap-8 lg:grid-cols-12" x-data="{ showFilters: false }">
        {{-- Botón Filtros en Móvil/Tablet --}}
        <div class="lg:hidden">
            <button
                type="button"
                x-on:click="showFilters = !showFilters"
                x-bind:aria-expanded="showFilters.toString()"
                class="flex min-h-[44px] w-full items-center justify-between rounded-xl border border-zinc-700/80 bg-carbon px-4 py-2.5 text-sm font-semibold text-white hover:border-amber-400/60 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
            >
                <span>Filtros de Categoría, Calidad y Precio</span>
                <span class="text-xs text-amber-300" x-text="showFilters ? 'Ocultar ▲' : 'Mostrar ▼'"></span>
            </button>
        </div>

        {{-- Filtros Laterales --}}
        <aside class="lg:col-span-3" x-bind:class="showFilters ? 'block' : 'hidden lg:block'" aria-label="Filtros de catálogo">
            <div class="chrome-surface space-y-6 rounded-2xl p-5">
                <div>
                    <h3 class="font-display text-lg font-bold uppercase tracking-wider text-white">Categoría</h3>
                    <div class="mt-3 space-y-1.5">
                        <button type="button" wire:click="$set('categoryId', null)"
                                class="w-full rounded-lg px-3 py-2 text-left text-sm transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 {{ is_null($categoryId) ? 'bg-amber-500/20 text-amber-300 font-semibold' : 'text-chrome-400 hover:bg-zinc-800/70 hover:text-white' }}">
                            Todas las categorías
                        </button>
                        @foreach($categories as $category)
                            <button type="button" wire:click="$set('categoryId', {{ $category['id'] }})"
                                    class="w-full rounded-lg px-3 py-2 text-left text-sm transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 {{ $categoryId === $category['id'] ? 'bg-amber-500/20 text-amber-300 font-semibold' : 'text-chrome-400 hover:bg-zinc-800/70 hover:text-white' }}">
                                {{ $category['name'] }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="border-t border-zinc-800 pt-5">
                    <label for="filter-quality" class="block font-display text-lg font-bold uppercase tracking-wider text-white">Calidad</label>
                    <select id="filter-quality" wire:model.live="quality"
                            class="mt-2 w-full rounded-xl border border-zinc-700 bg-obsidian px-3 py-2 text-sm text-white focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-400/40">
                        <option value="">Original y Alternativo</option>
                        <option value="original">Original / OEM</option>
                        <option value="alternativo">Alternativo Premium</option>
                    </select>
                </div>

                <div class="border-t border-zinc-800 pt-5">
                    <label for="filter-max-price" class="block font-display text-lg font-bold uppercase tracking-wider text-white">Precio Máximo ($)</label>
                    <input id="filter-max-price" type="number" min="0" step="1000" wire:model.live.debounce.300ms="maxPrice"
                           placeholder="Ej: 60000"
                           class="mt-2 w-full rounded-xl border border-zinc-700 bg-obsidian px-3 py-2 text-sm text-white placeholder-zinc-500 focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-400/40">
                </div>

                <div class="border-t border-zinc-800 pt-5">
                    <label class="inline-flex cursor-pointer items-center gap-2.5 text-sm text-chrome-200">
                        <input type="checkbox" wire:model.live="onlyInStock"
                               class="h-4 w-4 rounded border-zinc-600 bg-obsidian text-amber-500 focus:ring-amber-400">
                        Solo con stock inmediato
                    </label>
                </div>
            </div>
        </aside>

        {{-- Grilla de Productos --}}
        <div class="lg:col-span-9" aria-live="polite">
            {{-- Skeleton Loading --}}
            <div wire:loading.flex class="mb-6 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                @for($i = 0; $i < 6; $i++)
                    <div class="animate-pulse rounded-2xl border border-zinc-800 bg-carbon p-5">
                        <div class="h-40 rounded-xl bg-zinc-800/80"></div>
                        <div class="mt-4 h-4 w-2/3 rounded bg-zinc-800"></div>
                        <div class="mt-2 h-3 w-1/2 rounded bg-zinc-800/70"></div>
                        <div class="mt-6 h-9 rounded-xl bg-zinc-800"></div>
                    </div>
                @endfor
            </div>

            <div wire:loading.remove>
                @if($products->isEmpty())
                    <div class="chrome-surface rounded-2xl p-12 text-center">
                        <p class="font-display text-2xl font-bold uppercase text-white">Sin coincidencias</p>
                        <p class="mt-2 text-sm text-chrome-400">No encontramos repuestos con esos filtros. Probá limpiando la búsqueda o consultanos directo por WhatsApp.</p>
                        <button type="button" wire:click="clearFilters"
                                class="mt-5 rounded-xl gold-metallic-gradient px-5 py-2.5 text-sm font-bold text-black">
                            Ver todos los repuestos
                        </button>
                    </div>
                @else
                    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach($products as $product)
                            @php
                                $pricing = $priceAction->execute($product, $pricingMode, 1);
                            @endphp
                            <article wire:key="product-{{ $product->id }}" class="chrome-surface group flex flex-col justify-between rounded-2xl p-5 transition duration-300 hover:-translate-y-1">
                                <div>
                                    {{-- Visual Header --}}
                                    <div class="relative flex h-40 items-center justify-center overflow-hidden rounded-xl border border-zinc-800/80 bg-gradient-to-br from-zinc-900 via-obsidian to-purple-950/30">
                                        @if($product->image_path)
                                            <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}" loading="lazy" class="h-full w-full object-cover">
                                        @else
                                            <div class="text-center px-4">
                                                <span class="block font-display text-3xl font-extrabold tracking-widest text-zinc-700 group-hover:text-amber-500/40 transition">
                                                    {{ $product->sku }}
                                                </span>
                                                <span class="mt-1 block text-[11px] uppercase tracking-widest text-zinc-500">
                                                    {{ $product->category->name }}
                                                </span>
                                            </div>
                                        @endif

                                        <span class="absolute top-2.5 left-2.5 rounded-md px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider {{ $product->quality === 'original' ? 'bg-amber-400/90 text-black' : 'bg-zinc-800/90 text-chrome-200 border border-zinc-600/50' }}">
                                            {{ $product->quality }}
                                        </span>

                                        @if($pricingMode === 'mayorista' && $pricing['savings_percent'] > 0)
                                            <span class="absolute top-2.5 right-2.5 rounded-md bg-emerald-500/90 px-2 py-0.5 text-[10px] font-bold text-black">
                                                -{{ $pricing['savings_percent'] }}% GREMIO
                                            </span>
                                        @endif
                                    </div>

                                    <div class="mt-4">
                                        <p class="text-[11px] font-semibold uppercase tracking-wider text-amber-400/90">
                                            {{ $product->category->name }} @if($product->oem_code) • OEM {{ $product->oem_code }} @endif
                                        </p>
                                        <h3 class="mt-1 font-display text-xl font-bold leading-tight text-white">
                                            <a href="{{ route('products.show', $product->slug) }}" class="hover:text-amber-300 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 rounded">
                                                {{ $product->name }}
                                            </a>
                                        </h3>
                                        <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-chrome-400">
                                            {{ $product->description }}
                                        </p>
                                    </div>

                                    {{-- Compatibilidad --}}
                                    @if($product->bikeModels->isNotEmpty())
                                        <div class="mt-3 flex flex-wrap gap-1.5">
                                            @foreach($product->bikeModels->take(3) as $compat)
                                                <span class="rounded-md border border-zinc-700/70 bg-obsidian/80 px-2 py-0.5 text-[10px] font-medium text-chrome-200">
                                                    {{ $compat->brand->name }} {{ $compat->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                <div class="mt-5 border-t border-zinc-800/80 pt-4">
                                    <div class="flex items-end justify-between">
                                        <div>
                                            <span class="block text-[11px] uppercase tracking-wider text-chrome-400">
                                                {{ $pricingMode === 'mayorista' ? 'Precio Mayorista' : 'Precio Minorista' }}
                                            </span>
                                            <span class="font-display text-2xl font-extrabold text-white">
                                                ${{ number_format($pricing['unit_price'], 0, ',', '.') }}
                                            </span>
                                            @if($pricingMode === 'mayorista')
                                                <span class="ml-1.5 text-xs text-zinc-500 line-through">
                                                    ${{ number_format((float) $product->retail_price, 0, ',', '.') }}
                                                </span>
                                            @endif
                                        </div>

                                        <span class="text-xs font-semibold {{ $product->stock > 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                                            {{ $product->stock > 0 ? "Stock: {$product->stock}" : 'Sin stock' }}
                                        </span>
                                    </div>

                                    <button
                                        type="button"
                                        wire:click="addToCart({{ $product->id }})"
                                        @disabled($product->stock < 1)
                                        class="mt-4 flex w-full items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-bold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 {{ $product->stock > 0 ? 'gold-metallic-gradient text-black hover:brightness-110 shadow-lg shadow-amber-500/10' : 'cursor-not-allowed bg-zinc-800 text-zinc-500' }}"
                                    >
                                        @if($recentlyAddedId === $product->id)
                                            <span>¡Agregado al carrito!</span>
                                        @else
                                            <span>{{ $product->stock > 0 ? 'Agregar al carrito' : 'Consultar reposición' }}</span>
                                        @endif
                                    </button>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
