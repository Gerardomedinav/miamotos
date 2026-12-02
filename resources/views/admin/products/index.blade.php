@extends('admin.layout')

@section('title', 'Catálogo | Admin Mia Motorepuestos')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <h1 class="font-display text-3xl font-extrabold uppercase tracking-wide text-white">Gestión de Catálogo</h1>
        <form method="GET" class="flex gap-2">
            <input type="search" name="q" value="{{ $search }}" placeholder="Buscar SKU o nombre..."
                   class="rounded-xl border border-zinc-700 bg-carbon px-3.5 py-2 text-sm text-white">
            <button type="submit" class="rounded-xl border border-zinc-700 bg-graphite px-4 py-2 text-xs font-semibold text-white">Buscar</button>
        </form>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-12">
        {{-- Alta de Repuesto + Importador CSV --}}
        <div class="lg:col-span-4 space-y-6">
            <section class="chrome-surface rounded-2xl p-5">
                <h2 class="font-display text-xl font-bold uppercase text-white">Nuevo Repuesto</h2>
                <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="mt-4 space-y-3 text-sm">
                    @csrf
                    <select name="category_id" required class="w-full rounded-xl border border-zinc-700 bg-obsidian px-3 py-2 text-white">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    <input name="sku" required placeholder="SKU único (ej: MIA-MOT-099)" class="w-full rounded-xl border border-zinc-700 bg-obsidian px-3 py-2 text-white">
                    <input name="oem_code" placeholder="Código OEM (opcional)" class="w-full rounded-xl border border-zinc-700 bg-obsidian px-3 py-2 text-white">
                    <input name="name" required placeholder="Nombre del repuesto" class="w-full rounded-xl border border-zinc-700 bg-obsidian px-3 py-2 text-white">
                    <textarea name="description" rows="2" placeholder="Descripción técnica" class="w-full rounded-xl border border-zinc-700 bg-obsidian px-3 py-2 text-white"></textarea>
                    <select name="quality" class="w-full rounded-xl border border-zinc-700 bg-obsidian px-3 py-2 text-white">
                        <option value="original">Original / OEM</option>
                        <option value="alternativo">Alternativo</option>
                    </select>
                    <div class="grid grid-cols-2 gap-2">
                        <input name="retail_price" type="number" step="0.01" required placeholder="Precio Minorista" class="w-full rounded-xl border border-zinc-700 bg-obsidian px-3 py-2 text-white">
                        <input name="wholesale_price" type="number" step="0.01" required placeholder="Precio Mayorista" class="w-full rounded-xl border border-zinc-700 bg-obsidian px-3 py-2 text-white">
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input name="wholesale_min_qty" type="number" value="3" min="1" required placeholder="Mín. Mayorista" class="w-full rounded-xl border border-zinc-700 bg-obsidian px-3 py-2 text-white">
                        <input name="stock" type="number" value="10" min="0" required placeholder="Stock" class="w-full rounded-xl border border-zinc-700 bg-obsidian px-3 py-2 text-white">
                    </div>
                    <div>
                        <label class="block text-xs text-chrome-400 mb-1">Foto (JPG/PNG/WebP máx 2MB)</label>
                        <input name="image" type="file" accept="image/jpeg,image/png,image/webp" class="w-full text-xs text-chrome-400">
                    </div>
                    <button type="submit" class="w-full rounded-xl gold-metallic-gradient py-2.5 font-extrabold uppercase text-black">Guardar Repuesto</button>
                </form>
            </section>

            <section class="chrome-surface rounded-2xl p-5">
                <h2 class="font-display text-lg font-bold uppercase text-white">Importador Masivo CSV</h2>
                <p class="mt-1 text-xs text-chrome-400">Columnas: <code>sku,name,category_slug,retail_price,wholesale_price,stock,quality</code></p>
                <form method="POST" action="{{ route('admin.products.import') }}" enctype="multipart/form-data" class="mt-3 space-y-3">
                    @csrf
                    <input type="file" name="csv_file" accept=".csv,.txt" required class="w-full text-xs text-chrome-400">
                    <button type="submit" class="w-full rounded-xl border border-amber-400/50 bg-amber-500/10 py-2 text-xs font-bold uppercase text-amber-300">Importar CSV</button>
                </form>
            </section>
        </div>

        {{-- Tabla Edición Rápida --}}
        <div class="lg:col-span-8">
            <div class="chrome-surface overflow-x-auto rounded-2xl p-4">
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-zinc-800 uppercase text-chrome-400">
                        <tr>
                            <th class="py-3 px-2">SKU / Repuesto</th>
                            <th class="py-3 px-2">Minorista</th>
                            <th class="py-3 px-2">Mayorista</th>
                            <th class="py-3 px-2">Stock</th>
                            <th class="py-3 px-2">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800">
                        @foreach($products as $product)
                            <tr>
                                <td class="py-3 px-2">
                                    <span class="font-bold text-amber-400">{{ $product->sku }}</span>
                                    <p class="text-white font-medium">{{ $product->name }}</p>
                                </td>
                                <form method="POST" action="{{ route('admin.products.quick', $product) }}">
                                    @csrf
                                    @method('PATCH')
                                    <td class="py-3 px-2">
                                        <input type="number" step="0.01" name="retail_price" value="{{ $product->retail_price }}" class="w-24 rounded-lg border border-zinc-700 bg-obsidian px-2 py-1 text-white">
                                    </td>
                                    <td class="py-3 px-2">
                                        <input type="number" step="0.01" name="wholesale_price" value="{{ $product->wholesale_price }}" class="w-24 rounded-lg border border-zinc-700 bg-obsidian px-2 py-1 text-white">
                                    </td>
                                    <td class="py-3 px-2">
                                        <input type="number" name="stock" value="{{ $product->stock }}" class="w-16 rounded-lg border border-zinc-700 bg-obsidian px-2 py-1 text-white">
                                    </td>
                                    <td class="py-3 px-2 flex gap-1.5">
                                        <button type="submit" class="rounded-lg bg-amber-400 px-2.5 py-1 font-bold text-black">Guardar</button>
                                </form>
                                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg border border-rose-500/40 px-2 py-1 text-rose-300">X</button>
                                        </form>
                                    </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">{{ $products->links() }}</div>
            </div>
        </div>
    </div>
@endsection
