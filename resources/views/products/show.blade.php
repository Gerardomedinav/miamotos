@extends('layouts.app')

@section('title', $product->name.' | Mia Motorepuestos')
@section('meta_description', $product->name.' (SKU: '.$product->sku.'). '.($product->description ?: 'Repuesto para moto con venta Mayorista y Minorista en Mia Motorepuestos.'))
@section('canonical', route('products.show', $product->slug))
@section('og_type', 'product')

@push('head')
@php
    $productSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $product->name,
        'sku' => $product->sku,
        'mpn' => $product->oem_code ?: $product->sku,
        'description' => $product->description,
        'category' => $product->category->name,
        'image' => $product->image_path ? asset($product->image_path) : asset('images/hero-poster.jpg'),
        'offers' => [
            '@type' => 'Offer',
            'url' => route('products.show', $product->slug),
            'priceCurrency' => 'ARS',
            'price' => (float) $product->retail_price,
            'availability' => $product->stock > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            'seller' => [
                '@type' => 'AutoPartsStore',
                'name' => 'Mia Motorepuestos',
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($productSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@endpush

@section('content')
    <section class="mx-auto max-w-5xl px-4 py-12 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="mb-6 text-xs text-chrome-400">
            <a href="{{ route('home') }}" class="hover:text-amber-300">Inicio</a>
            <span class="mx-2">/</span>
            <a href="{{ route('home') }}#catalogo" class="hover:text-amber-300">{{ $product->category->name }}</a>
            <span class="mx-2">/</span>
            <span class="text-white">{{ $product->name }}</span>
        </nav>

        <article class="chrome-surface rounded-3xl p-6 sm:p-10 shadow-2xl">
            <div class="grid gap-8 md:grid-cols-12">
                <div class="md:col-span-5 space-y-3">
                    <div class="flex min-h-[240px] items-center justify-center rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-obsidian to-purple-950/30 p-6">
                        @if($product->image_path)
                            <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}" loading="lazy" class="max-h-72 w-full rounded-xl object-contain">
                        @else
                            <div class="text-center">
                                <span class="block font-display text-4xl font-extrabold tracking-widest text-zinc-700">{{ $product->sku }}</span>
                                <span class="mt-2 block text-xs uppercase tracking-widest text-amber-400">{{ $product->category->name }}</span>
                            </div>
                        @endif
                    </div>

                    @if(!empty($product->gallery) && is_array($product->gallery))
                        <div class="grid grid-cols-4 gap-2">
                            @foreach($product->gallery as $idx => $imgPath)
                                <div class="overflow-hidden rounded-lg border border-zinc-800 bg-obsidian p-1">
                                    <img src="{{ asset($imgPath) }}" alt="{{ $product->name }} vista {{ $idx + 1 }}" loading="lazy" class="h-14 w-full rounded object-cover">
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="md:col-span-7 flex flex-col justify-between">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-md px-2.5 py-1 text-xs font-bold uppercase {{ $product->quality === 'original' ? 'bg-amber-400 text-black' : 'bg-zinc-800 text-chrome-200 border border-zinc-700' }}">
                                {{ $product->quality }}
                            </span>

                            @if($product->stock > 5)
                                <span class="rounded-md border border-emerald-500/40 bg-emerald-500/15 px-2.5 py-1 text-xs font-semibold text-emerald-300">
                                    En stock ({{ $product->stock }} u.)
                                </span>
                            @elseif($product->stock > 0)
                                <span class="rounded-md border border-amber-500/40 bg-amber-500/15 px-2.5 py-1 text-xs font-semibold text-amber-300">
                                    Últimas {{ $product->stock }} unidades
                                </span>
                            @else
                                <span class="rounded-md border border-rose-500/40 bg-rose-500/15 px-2.5 py-1 text-xs font-semibold text-rose-300">
                                    Sin stock inmediato
                                </span>
                            @endif

                            @if($product->oem_code)
                                <span class="text-xs text-chrome-400">OEM: <strong class="text-white">{{ $product->oem_code }}</strong></span>
                            @endif
                        </div>

                        <h1 class="mt-3 font-display text-3xl font-extrabold uppercase tracking-wide text-white sm:text-4xl">
                            {{ $product->name }}
                        </h1>

                        <p class="mt-4 text-sm leading-relaxed text-chrome-200">
                            {{ $product->description }}
                        </p>

                        @if($product->bikeModels->isNotEmpty())
                            <div class="mt-6">
                                <h2 class="text-xs font-semibold uppercase tracking-wider text-chrome-400">Tabla de Compatibilidades</h2>
                                <div class="mt-2 overflow-x-auto rounded-xl border border-zinc-800 bg-obsidian/80">
                                    <table class="w-full text-left text-xs">
                                        <thead class="border-b border-zinc-800 text-[11px] uppercase text-chrome-400">
                                            <tr>
                                                <th class="px-3 py-2">Marca</th>
                                                <th class="px-3 py-2">Modelo</th>
                                                <th class="px-3 py-2">Cilindrada</th>
                                                <th class="px-3 py-2">Años</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-zinc-800/70 text-chrome-200">
                                            @foreach($product->bikeModels as $compat)
                                                <tr>
                                                    <td class="px-3 py-2 font-semibold text-white">{{ $compat->brand->name }}</td>
                                                    <td class="px-3 py-2">{{ $compat->name }}</td>
                                                    <td class="px-3 py-2">{{ $compat->displacement_cc }} cc</td>
                                                    <td class="px-3 py-2 text-chrome-400">
                                                        {{ $compat->year_from ? ($compat->year_to ? "{$compat->year_from}–{$compat->year_to}" : "{$compat->year_from}+") : 'Todos' }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="mt-8 border-t border-zinc-800 pt-6">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="rounded-xl border border-zinc-800 bg-obsidian/80 p-3.5">
                                <span class="block text-[11px] uppercase tracking-wider text-chrome-400">Precio Minorista</span>
                                <span class="font-display text-2xl font-extrabold text-white">${{ number_format((float) $product->retail_price, 0, ',', '.') }}</span>
                            </div>
                            <div class="rounded-xl border border-amber-500/30 bg-amber-500/10 p-3.5">
                                <span class="block text-[11px] uppercase tracking-wider text-amber-300">Mayorista ({{ $product->wholesale_min_qty }}+ u.)</span>
                                <span class="font-display text-2xl font-extrabold gold-metallic-text">${{ number_format((float) $product->wholesale_price, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="mt-5 flex flex-col gap-3 sm:flex-row">
                            <button
                                type="button"
                                x-data
                                x-on:click="$dispatch('add-to-cart', { productId: {{ $product->id }} })"
                                @disabled($product->stock < 1)
                                class="inline-flex min-h-[44px] flex-1 items-center justify-center rounded-xl px-6 py-3 text-sm font-extrabold uppercase tracking-wider transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 {{ $product->stock > 0 ? 'gold-metallic-gradient text-black hover:brightness-110' : 'cursor-not-allowed bg-zinc-800 text-zinc-500' }}"
                            >
                                {{ $product->stock > 0 ? 'Agregar al carrito' : 'Sin stock disponible' }}
                            </button>

                            <a href="https://wa.me/5493704825728?text={{ rawurlencode('Hola Mia Motorepuestos! Quiero pedir directo: '.$product->name.' (SKU: '.$product->sku.')') }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex min-h-[44px] flex-1 items-center justify-center rounded-xl border border-emerald-400/50 bg-emerald-500/15 px-5 py-3 text-sm font-bold text-emerald-200 hover:bg-emerald-500/25 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400">
                                Pedir por WhatsApp ({{ $product->sku }})
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </article>
    </section>
@endsection
