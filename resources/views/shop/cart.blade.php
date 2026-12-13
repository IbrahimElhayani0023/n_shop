<x-layouts.app>
    <x-slot:title>Panier</x-slot:title>

    <div class="flex items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-semibold text-stone-900">Votre panier</h1>
            <p class="mt-2 text-sm text-stone-600">Vérifiez vos articles avant de passer commande.</p>
        </div>
        <a href="{{ route('home') }}" class="text-sm font-medium text-emerald-700 hover:text-emerald-800">Continuer mes achats</a>
    </div>

    <div class="mt-8 grid gap-8 lg:grid-cols-3">
        <div class="lg:col-span-2">
            @if ($items->isEmpty())
                <div class="rounded-2xl border border-dashed border-stone-300 bg-white px-6 py-12 text-center">
                    <p class="text-base font-medium text-stone-900">Votre panier est vide.</p>
                    <p class="mt-2 text-sm text-stone-600">Découvrez nos produits et ajoutez vos favoris au panier.</p>
                    <a href="{{ route('home') }}" class="mt-6 inline-flex rounded-lg bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">Voir le catalogue</a>
                </div>
            @else
                <div class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
                    <ul class="divide-y divide-stone-200">
                        @foreach ($items as $item)
                            <li class="p-5 sm:p-6">
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                                    <div class="h-24 w-24 flex-shrink-0 overflow-hidden rounded-xl bg-stone-100">
                                        @if ($item->product?->image_path)
                                            <img src="{{ asset('storage/'.$item->product->image_path) }}" alt="{{ $item->product->name }}" class="h-full w-full object-cover">
                                        @else
                                            <div class="flex h-full w-full items-center justify-center text-xs text-stone-400">Aucune image</div>
                                        @endif
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">{{ $item->product?->category?->name }}</p>
                                        <h2 class="mt-1 text-lg font-semibold text-stone-900">
                                            @if ($item->product)
                                                <a href="{{ route('products.show', $item->product) }}" class="hover:text-emerald-700">{{ $item->product->name }}</a>
                                            @else
                                                Produit indisponible
                                            @endif
                                        </h2>
                                        <p class="mt-1 text-sm text-stone-600">{{ number_format((float) $item->product->price, 2, ',', ' ') }} € / unité</p>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <form method="POST" action="{{ route('cart.items.update', $item) }}" class="flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <label for="quantity-{{ $item->id }}" class="sr-only">Quantité</label>
                                            <input id="quantity-{{ $item->id }}" name="quantity" type="number" min="1" max="{{ $item->product->stock }}" value="{{ $item->quantity }}"
                                                class="w-20 rounded-lg border-stone-300 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                                            <button type="submit" class="rounded-lg border border-stone-300 px-3 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">Mettre à jour</button>
                                        </form>
                                        <form method="POST" action="{{ route('cart.items.destroy', $item) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50">Retirer</button>
                                        </form>
                                    </div>
                                    <div class="text-right sm:w-28">
                                        <p class="text-sm text-stone-500">Sous-total</p>
                                        <p class="font-semibold text-stone-900">{{ number_format((float) $item->product->price * $item->quantity, 2, ',', ' ') }} €</p>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <div>
            <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-stone-900">Récapitulatif</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <dt class="text-stone-600">Articles</dt>
                        <dd class="font-medium text-stone-900">{{ $items->sum('quantity') }}</dd>
                    </div>
                    <div class="flex items-center justify-between border-t border-stone-200 pt-3">
                        <dt class="text-base font-semibold text-stone-900">Total</dt>
                        <dd class="text-base font-semibold text-stone-900">{{ number_format((float) $total, 2, ',', ' ') }} €</dd>
                    </div>
                </dl>

                @if ($items->isNotEmpty())
                    <a href="{{ route('checkout.create') }}" class="mt-6 inline-flex w-full items-center justify-center rounded-lg bg-emerald-700 px-4 py-3 text-sm font-semibold text-white hover:bg-emerald-800">
                        Passer la commande
                    </a>
                @endif
            </div>
        </div>
    </div>
</x-layouts.app>
