<!DOCTYPE html>
<html lang="es-AR" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Acceso Admin | Mia Motorepuestos</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-obsidian px-4 text-chrome-200 font-sans antialiased">
    <div class="chrome-surface w-full max-w-md rounded-2xl p-8 shadow-2xl">
        <div class="text-center">
            <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl gold-metallic-gradient text-black font-display text-2xl font-extrabold">MM</span>
            <h1 class="mt-4 font-display text-2xl font-extrabold uppercase tracking-wide text-white">Backoffice Mia Motos</h1>
            <p class="mt-1 text-xs text-chrome-400">Acceso exclusivo para administradores</p>
        </div>

        @if($errors->any())
            <div class="mt-5 rounded-xl border border-rose-500/40 bg-rose-500/15 px-4 py-3 text-xs text-rose-200">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-chrome-400">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                       class="mt-1.5 w-full rounded-xl border border-zinc-700 bg-obsidian px-3.5 py-2.5 text-sm text-white focus:border-amber-400 focus:outline-none">
            </div>
            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-chrome-400">Contraseña</label>
                <input id="password" name="password" type="password" required
                       class="mt-1.5 w-full rounded-xl border border-zinc-700 bg-obsidian px-3.5 py-2.5 text-sm text-white focus:border-amber-400 focus:outline-none">
            </div>
            <label class="inline-flex items-center gap-2 text-xs text-chrome-400">
                <input type="checkbox" name="remember" class="rounded border-zinc-600 bg-obsidian text-amber-500">
                Recordar sesión
            </label>
            <button type="submit" class="w-full rounded-xl gold-metallic-gradient py-3 text-sm font-extrabold uppercase tracking-wider text-black hover:brightness-110">
                Ingresar al Panel
            </button>
        </form>
    </div>
</body>
</html>
