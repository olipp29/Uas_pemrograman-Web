<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'CafePOS' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-pink-50 via-rose-50 to-pink-100 text-slate-800">
    @auth
    <nav class="sticky top-0 z-20 border-b border-pink-200/80 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-3">
            <a href="{{ route('orders.index') }}" class="flex items-center gap-2 font-bold text-rose-600">
                <span class="rounded-xl bg-pink-500 px-2.5 py-1 text-xs text-white">POS</span>
                <span>CafePOS</span>
            </a>

            <div class="flex flex-wrap items-center gap-2 text-sm font-medium">
                <a href="{{ route('orders.index') }}" class="rounded-xl px-3 py-1.5 {{ request()->routeIs('orders.*') ? 'bg-pink-500 text-white' : 'text-pink-900 hover:bg-pink-100' }}">Kasir</a>
                <a href="{{ route('menus.index') }}" class="rounded-xl px-3 py-1.5 {{ request()->routeIs('menus.*') ? 'bg-pink-500 text-white' : 'text-pink-900 hover:bg-pink-100' }}">Menu</a>
                <a href="{{ route('tables.index') }}" class="rounded-xl px-3 py-1.5 {{ request()->routeIs('tables.*') ? 'bg-pink-500 text-white' : 'text-pink-900 hover:bg-pink-100' }}">Meja</a>
                <a href="{{ route('reservations.index') }}" class="rounded-xl px-3 py-1.5 {{ request()->routeIs('reservations.*') ? 'bg-pink-500 text-white' : 'text-pink-900 hover:bg-pink-100' }}">Reservasi</a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="rounded-xl border border-rose-200 bg-rose-50 px-3 py-1.5 text-rose-700 hover:bg-rose-100">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>
    @endauth

    <main class="mx-auto max-w-7xl px-4 py-6">
        @if (session('success'))
            <div class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 shadow-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
