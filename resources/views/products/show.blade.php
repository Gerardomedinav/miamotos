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
                <div class="md:col-span-5 flex min-h-[240px] items-center justify-center rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-obsidian to-purple-950/30 p-6">
                    @if($product->image_path)
                        <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}" loading="lazy" class="max-h-72 w-full rounded-xl object-contain">
                    @else
                        <div class="text-center">
                            <span class="block font-display text-4xl font-extrabold tracking-widest text-zinc-700">{{ $product->sku }}</span>
                            <span class="mt-2 block text-xs uppercase tracking-widest text-amber-400">{{ $product->category->name }}</span>
                        </div>
                    @endif
                </div>

                <div class="md:col-span-7 flex flex-col justify-between">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-md px-2.5 py-1 text-xs font-bold uppercase {{ $product->quality === 'original' ? 'bg-amber-400 text-black' : 'bg-zinc-800 text-chrome-200 border border-zinc-700' }}">
                                {{ $product->quality }}
                            </span>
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
                            <div class="mt-5">
                                <h2 class="text-xs font-semibold uppercase tracking-wider text-chrome-400">Motos Compatibles</h2>
                                <div class="mt-2 flex flex-wrap gap-2">
                                    @foreach($product->bikeModels as $compat)
                                        <span class="rounded-lg border border-zinc-700 bg-obsidian/80 px-3 py-1 text-xs font-medium text-chrome-200">
                                            {{ $compat->brand->name }} {{ $compat->name }} ({{ $compat->displacement_cc }}cc)
                                        </span>
                                    @endforeach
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
                            <a href="https://wa.me/5493704825728?text={{ rawurlencode('Hola Mia Motorepuestos! Quiero pedir: '.$product->name.' (SKU: '.$product->sku.')') }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex min-h-[44px] flex-1 items-center justify-center rounded-xl gold-metallic-gradient px-6 py-3 text-sm font-extrabold uppercase tracking-wider text-black hover:brightness-110 transition">
                                Pedir por WhatsApp
                            </a>
                            <a href="{{ route('home') }}#catalogo"
                               class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-zinc-700 bg-carbon px-5 py-3 text-sm font-semibold text-white hover:border-amber-400 transition">
                                Volver al Catálogo
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </article>
    </section>
@endsection
