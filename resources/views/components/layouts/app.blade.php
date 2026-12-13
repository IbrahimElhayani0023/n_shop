<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name', 'Boutique') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-50 text-stone-900 antialiased">
    @php
        $cartCount = 0;
        if (auth()->check() && auth()->user()->isClient()) {
            $cartCount = \App\Models\CartItem::query()
                ->whereHas('cart', fn ($query) => $query->where('user_id', auth()->id()))
                ->sum('quantity');
        }
    @endphp
    <div class="flex min-h-screen flex-col">
        <header class="sticky top-0 z-30 border-b border-stone-200 bg-white/95 backdrop-blur">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-8">
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-emerald-700 text-lg font-bold text-white">N</span>
                        <span class="text-lg font-semibold tracking-tight text-stone-900">N Shop</span>
                    </a>
                    <nav class="hidden items-center gap-6 text-sm font-medium text-stone-700 md:flex">
                        <a href="{{ route('home') }}" class="hover:text-emerald-700 {{ request()->routeIs('home') || request()->routeIs('products.*') ? 'text-emerald-700' : '' }}">Catalogue</a>
                        @auth
                            @can('place-orders')
                                <a href="{{ route('cart.index') }}" class="inline-flex items-center gap-2 hover:text-emerald-700 {{ request()->routeIs('cart.*') ? 'text-emerald-700' : '' }}">
                                    Panier
                                    <span class="inline-flex min-w-6 items-center justify-center rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-800">{{ $cartCount }}</span>
                                </a>
                                <a href="{{ route('orders.index') }}" class="hover:text-emerald-700 {{ request()->routeIs('orders.*') ? 'text-emerald-700' : '' }}">Mes commandes</a>
                            @endcan
                            @can('access-admin')
                                <a href="{{ route('admin.dashboard') }}" class="hover:text-emerald-700 {{ request()->routeIs('admin.*') ? 'text-emerald-700' : '' }}">Administration</a>
                            @endcan
                        @endauth
                    </nav>
                </div>

                <div class="flex items-center gap-3">
                    @guest
                        <a href="{{ route('login') }}" class="rounded-lg px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-100">Connexion</a>
                        <a href="{{ route('register') }}" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-800">Inscription</a>
                    @endguest
                    @auth
                        <span class="hidden text-sm text-stone-600 sm:inline">Bonjour, <span class="font-medium text-stone-900">{{ auth()->user()->name }}</span></span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-100">Déconnexion</button>
                        </form>
                    @endauth
                </div>
            </div>
            <div class="border-t border-stone-100 px-4 py-3 md:hidden">
                <nav class="mx-auto flex max-w-7xl flex-wrap gap-x-4 gap-y-2 text-sm font-medium text-stone-700">
                    <a href="{{ route('home') }}" class="hover:text-emerald-700">Catalogue</a>
                    @auth
                        @can('place-orders')
                            <a href="{{ route('cart.index') }}" class="hover:text-emerald-700">Panier ({{ $cartCount }})</a>
                            <a href="{{ route('orders.index') }}" class="hover:text-emerald-700">Mes commandes</a>
                        @endcan
                        @can('access-admin')
                            <a href="{{ route('admin.dashboard') }}" class="hover:text-emerald-700">Administration</a>
                        @endcan
                    @endauth
                </nav>
            </div>
        </header>

        <main class="flex-1">
            <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                @if (session('success'))
                    <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <p class="font-medium">Veuillez corriger les erreurs suivantes :</p>
                        <ul class="mt-2 list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </div>
        </main>

        <footer class="border-t border-stone-200 bg-white">
            <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-6 text-sm text-stone-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
                <p>&copy; {{ date('Y') }} N Shop. Tous droits réservés.</p>
                <p>Une boutique simple, locale et de qualité.</p>
            </div>
        </footer>
    </div>
</body>
</html>
