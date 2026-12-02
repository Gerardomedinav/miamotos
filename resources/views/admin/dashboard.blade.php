@extends('admin.layout')

@section('title', 'Métricas | Admin Mia Motorepuestos')

@section('content')
    <h1 class="font-display text-3xl font-extrabold uppercase tracking-wide text-white">Resumen Operativo</h1>

    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <div class="chrome-surface rounded-2xl p-5">
            <span class="text-xs uppercase tracking-wider text-chrome-400">Pedidos Hoy</span>
            <p class="mt-2 font-display text-4xl font-extrabold text-white">{{ $todayOrders }}</p>
        </div>
        <div class="chrome-surface rounded-2xl p-5">
            <span class="text-xs uppercase tracking-wider text-chrome-400">Pedidos Semana</span>
            <p class="mt-2 font-display text-4xl font-extrabold text-amber-300">{{ $weekOrders }}</p>
        </div>
        <div class="chrome-surface rounded-2xl p-5">
            <span class="text-xs uppercase tracking-wider text-chrome-400">Facturación Estimada (Semana)</span>
            <p class="mt-2 font-display text-4xl font-extrabold gold-metallic-text">${{ number_format($weekRevenue, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="chrome-surface rounded-2xl p-6">
            <h2 class="font-display text-xl font-bold uppercase text-white">Alertas de Stock Bajo (&le; 10 u.)</h2>
            <div class="mt-4 divide-y divide-zinc-800 text-sm">
                @forelse($lowStockProducts as $item)
                    <div class="flex items-center justify-between py-2.5">
                        <div>
                            <span class="text-xs font-semibold text-amber-400">{{ $item->sku }}</span>
                            <p class="text-white">{{ $item->name }}</p>
                        </div>
                        <span class="rounded-md bg-rose-500/20 px-2.5 py-1 text-xs font-bold text-rose-300">{{ $item->stock }} u.</span>
                    </div>
                @empty
                    <p class="py-4 text-xs text-chrome-400">Todo el catálogo tiene stock saludable.</p>
                @endforelse
            </div>
        </section>

        <section class="chrome-surface rounded-2xl p-6">
            <h2 class="font-display text-xl font-bold uppercase text-white">Repuestos Más Consultados</h2>
            <div class="mt-4 divide-y divide-zinc-800 text-sm">
                @foreach($topSearchedProducts as $item)
                    <div class="flex items-center justify-between py-2.5">
                        <div>
                            <span class="text-xs font-semibold text-amber-400">{{ $item->sku }}</span>
                            <p class="text-white">{{ $item->name }}</p>
                        </div>
                        <span class="text-xs text-chrome-400">{{ $item->search_hits }} búsquedas • {{ $item->stock }} u.</span>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection
