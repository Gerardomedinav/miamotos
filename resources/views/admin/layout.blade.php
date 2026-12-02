<!DOCTYPE html>
<html lang="es-AR" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin | Mia Motorepuestos')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen overflow-x-hidden bg-obsidian text-chrome-200 font-sans antialiased">
    <header class="border-b border-zinc-800 bg-graphite">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:gap-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center gap-3 sm:gap-6">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg gold-metallic-gradient text-black font-display font-extrabold">MM</span>
                    <span class="font-display text-lg font-extrabold uppercase tracking-wider text-white">Panel Mia</span>
                </a>
                <nav aria-label="Navegación de administración" class="flex flex-wrap items-center gap-3 text-xs sm:gap-4 sm:text-sm">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-amber-300 {{ request()->routeIs('admin.dashboard') ? 'text-amber-300 font-semibold' : 'text-chrome-400' }}">Métricas</a>
                    <a href="{{ route('admin.products.index') }}" class="hover:text-amber-300 {{ request()->routeIs('admin.products.*') ? 'text-amber-300 font-semibold' : 'text-chrome-400' }}">Catálogo</a>
                    <a href="{{ route('admin.orders.index') }}" class="hover:text-amber-300 {{ request()->routeIs('admin.orders.*') ? 'text-amber-300 font-semibold' : 'text-chrome-400' }}">Pedidos</a>
                    <a href="{{ route('admin.agent-audit') }}" class="hover:text-amber-300 {{ request()->routeIs('admin.agent-audit') ? 'text-amber-300 font-semibold' : 'text-chrome-400' }}">Auditoría IA</a>
                    <a href="{{ route('home') }}" target="_blank" class="text-zinc-500 hover:text-white">Ver tienda &nearr;</a>
                </nav>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="rounded-lg border border-zinc-700 px-3 py-1.5 text-xs font-semibold text-chrome-200 hover:border-rose-400 hover:text-rose-300">
                    Cerrar sesión
                </button>
            </form>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        @if(session('status'))
            <div class="mb-6 rounded-xl border border-emerald-500/40 bg-emerald-500/15 px-4 py-3 text-sm font-medium text-emerald-200">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 rounded-xl border border-rose-500/40 bg-rose-500/15 px-4 py-3 text-sm text-rose-200">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
