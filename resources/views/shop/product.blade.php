<x-layouts.app>
    <x-slot:title>{{ $product->name }}</x-slot:title>

    <div class="mb-6">
        <a href="{{ route('home') }}" class="text-sm font-medium text-emerald-700 hover:text-emerald-800">&larr; Retour au catalogue</a>
    </div>

    <div class="grid gap-10 lg:grid-cols-2">
        <div class="overflow-hidden rounded-3xl border border-stone-200 bg-stone-100">
            @if ($product->image_path)
                <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
            @else
                <div class="flex min-h-96 items-center justify-center bg-gradient-to-br from-stone-100 to-stone-200 text-stone-400">
                    <span class="text-base font-medium">Aucune image disponible</span>
                </div>
            @endif
        </div>

        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-emerald-700">{{ $product->category?->name }}</p>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight text-stone-900">{{ $product->name }}</h1>
            <p class="mt-4 text-2xl font-semibold text-stone-900">{{ number_format((float) $product->price, 2, ',', ' ') }} €</p>

            <div class="mt-4">
                @if ($product->stock > 0)
                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-sm font-medium text-emerald-700">En stock ({{ $product->stock }} disponible{{ $product->stock > 1 ? 's' : '' }})</span>
                @else
                    <span class="inline-flex items-center rounded-full bg-red-50 px-3 py-1 text-sm font-medium text-red-700">Rupture de stock</span>
                @endif
            </div>

            <div class="mt-6 prose prose-stone max-w-none text-stone-700">
                <p>{{ $product->description }}</p>
            </div>

            <div class="mt-8 rounded-2xl border border-stone-200 bg-white p-6">
                @auth
                    @can('place-orders')
                        @if ($product->stock > 0)
                            <form method="POST" action="{{ route('cart.store') }}" class="flex flex-col gap-4 sm:flex-row sm:items-end">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <div class="sm:w-32">
                                    <label for="quantity" class="block text-sm font-medium text-stone-700">Quantité</label>
                                    <input id="quantity" name="quantity" type="number" min="1" max="{{ $product->stock }}" value="1"
                                        class="mt-1 block w-full rounded-lg border-stone-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                                </div>
                                <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-emerald-700 px-6 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">
                                    Ajouter au panier
                                </button>
                            </form>
                        @else
                            <p class="text-sm text-stone-600">Ce produit est momentanément indisponible.</p>
                        @endif
                    @else
                        <p class="text-sm text-stone-600">L’ajout au panier est réservé aux comptes clients.</p>
                    @endcan
                @else
                    <p class="text-sm text-stone-700">
                        <a href="{{ route('login') }}" class="font-medium text-emerald-700 hover:text-emerald-800">Connectez-vous</a>
                        ou
                        <a href="{{ route('register') }}" class="font-medium text-emerald-700 hover:text-emerald-800">créez un compte</a>
                        pour ajouter ce produit au panier.
                    </p>
                @endauth
            </div>
        </div>
    </div>
</x-layouts.app>
