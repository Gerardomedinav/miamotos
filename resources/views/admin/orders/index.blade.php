@extends('admin.layout')

@section('title', 'Pedidos | Admin Mia Motorepuestos')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="font-display text-3xl font-extrabold uppercase tracking-wide text-white">Pedidos y Facturación</h1>
        <form method="GET" class="flex gap-2">
            <select name="status" class="rounded-xl border border-zinc-700 bg-carbon px-3 py-2 text-xs text-white">
                <option value="">Todos los estados</option>
                @foreach($statuses as $key => $label)
                    <option value="{{ $key }}" @selected($currentStatus === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-xl border border-zinc-700 bg-graphite px-4 py-2 text-xs font-semibold text-white">Filtrar</button>
        </form>
    </div>

    <div class="mt-6 space-y-4">
        @forelse($orders as $order)
            <div class="chrome-surface rounded-2xl p-5">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-zinc-800 pb-3">
                    <div>
                        <span class="font-display text-xl font-extrabold text-amber-300">{{ $order->order_number }}</span>
                        <span class="ml-2 text-xs text-chrome-400">{{ $order->created_at->format('d/m/Y H:i') }} • Lista: <strong class="uppercase text-white">{{ $order->pricing_mode }}</strong></span>
                        @if($order->customer_name)
                            <span class="ml-2 text-xs text-white">• Cliente: {{ $order->customer_name }}</span>
                        @endif
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="font-display text-xl font-extrabold text-white">${{ number_format((float) ($order->total > 0 ? $order->total : $order->subtotal), 0, ',', '.') }}</span>
                        <a href="{{ route('admin.orders.receipt', $order) }}" target="_blank"
                           class="rounded-lg border border-zinc-700 bg-obsidian px-3 py-1.5 text-xs font-semibold text-chrome-200 hover:border-amber-400">
                            Comprobante / PDF
                        </a>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="mt-4 grid gap-3 sm:grid-cols-12 sm:items-end">
                    @csrf
                    @method('PATCH')
                    <div class="sm:col-span-3">
                        <label for="order-status-{{ $order->id }}" class="block text-[11px] uppercase text-chrome-400">Estado</label>
                        <select id="order-status-{{ $order->id }}" name="status" class="mt-1 w-full rounded-xl border border-zinc-700 bg-obsidian px-3 py-2 text-xs text-white focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-400/40">
                            @foreach($statuses as $key => $label)
                                <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-7">
                        <label for="order-notes-{{ $order->id }}" class="block text-[11px] uppercase text-amber-400">Notas Internas (Solo Admin — No visible al cliente)</label>
                        <input id="order-notes-{{ $order->id }}" type="text" name="internal_notes" value="{{ $order->internal_notes }}" placeholder="Ej: Seña recibida, retirar en mostrador..."
                               class="mt-1 w-full rounded-xl border border-zinc-700 bg-obsidian px-3 py-2 text-xs text-white focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-400/40">
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="w-full rounded-xl gold-metallic-gradient py-2 text-xs font-extrabold uppercase text-black">Actualizar</button>
                    </div>
                </form>
            </div>
        @empty
            <div class="chrome-surface rounded-2xl p-10 text-center text-sm text-chrome-400">No hay pedidos registrados todavía.</div>
        @endforelse
    </div>

    <div class="mt-6">{{ $orders->links() }}</div>
@endsection
