@extends('admin.layout')

@section('title', 'Auditoría del Agente | Admin Mia Motorepuestos')

@section('content')
    <h1 class="font-display text-3xl font-extrabold uppercase tracking-wide text-white">Auditoría del Agente IA (WhatsApp / n8n)</h1>
    <p class="mt-1 text-sm text-chrome-400">Consultas recibidas por la API y repuestos buscados sin stock para optimizar compras y prompts.</p>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <section class="chrome-surface rounded-2xl p-6">
            <h2 class="font-display text-xl font-bold uppercase text-rose-300">Búsquedas Sin Stock / Sin Coincidencias</h2>
            <div class="mt-4 divide-y divide-zinc-800 text-xs">
                @forelse($outOfStockQueries as $log)
                    <div class="flex items-center justify-between py-2.5">
                        <div>
                            <p class="font-semibold text-white">"{{ $log->query }}"</p>
                            <span class="text-chrome-400">Moto: {{ $log->moto ?: 'No especificada' }} • {{ $log->created_at->diffForHumans() }}</span>
                        </div>
                        <span class="rounded bg-rose-500/20 px-2 py-0.5 font-bold text-rose-300">{{ $log->results_count }} res.</span>
                    </div>
                @empty
                    <p class="py-4 text-chrome-400">Sin búsquedas fallidas registradas.</p>
                @endforelse
            </div>
        </section>

        <section class="chrome-surface rounded-2xl p-6">
            <h2 class="font-display text-xl font-bold uppercase text-white">Historial Reciente del Agente</h2>
            <div class="mt-4 divide-y divide-zinc-800 text-xs">
                @forelse($recentLogs as $log)
                    <div class="flex items-center justify-between py-2.5">
                        <div>
                            <span class="rounded bg-zinc-800 px-1.5 py-0.5 text-[10px] uppercase text-amber-300">{{ $log->source }}</span>
                            <span class="ml-1.5 font-semibold text-white">{{ $log->query }}</span>
                            @if($log->customer_phone)
                                <span class="ml-1 text-chrome-400">({{ $log->customer_phone }})</span>
                            @endif
                        </div>
                        <span class="text-chrome-400">{{ $log->results_count }} res.</span>
                    </div>
                @empty
                    <p class="py-4 text-chrome-400">Sin actividad registrada todavía.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
