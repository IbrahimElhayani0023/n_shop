<x-layouts.app>
    <x-slot:title>Finaliser la commande</x-slot:title>

    <div class="mb-6">
        <a href="{{ route('cart.index') }}" class="text-sm font-medium text-emerald-700 hover:text-emerald-800">&larr; Retour au panier</a>
    </div>

    <h1 class="text-3xl font-semibold text-stone-900">Finaliser la commande</h1>
    <p class="mt-2 text-sm text-stone-600">Vérifiez votre commande et renseignez votre adresse de livraison.</p>

    <div class="mt-8 grid gap-8 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-stone-900">Adresse de livraison</h2>
                <form method="POST" action="{{ route('checkout.store') }}" class="mt-5 space-y-5">
                    @csrf
                    <div>
                        <label for="shipping_address" class="block text-sm font-medium text-stone-700">Adresse complète</label>
                        <textarea id="shipping_address" name="shipping_address" rows="5" required
                            placeholder="Nom et prénom&#10;Numéro et rue&#10;Code postal, ville&#10;Pays"
                            class="mt-1 block w-full rounded-lg border-stone-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">{{ old('shipping_address') }}</textarea>
                        <p class="mt-2 text-xs text-stone-500">Indiquez l’adresse complète pour la livraison de votre commande.</p>
                    </div>
                    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-emerald-700 px-6 py-3 text-sm font-semibold text-white hover:bg-emerald-800">
                        Confirmer la commande
                    </button>
                </form>
            </div>
        </div>

        <div>
            <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-stone-900">Votre commande</h2>
                <ul class="mt-4 divide-y divide-stone-200">
                    @foreach ($items as $item)
                        <li class="flex items-start justify-between gap-4 py-3 text-sm">
                            <div>
                                <p class="font-medium text-stone-900">{{ $item->product->name }}</p>
                                <p class="text-stone-500">Qté : {{ $item->quantity }}</p>
                            </div>
                            <p class="font-medium text-stone-900">{{ number_format((float) $item->product->price * $item->quantity, 2, ',', ' ') }} €</p>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-4 flex items-center justify-between border-t border-stone-200 pt-4">
                    <p class="text-base font-semibold text-stone-900">Total</p>
                    <p class="text-base font-semibold text-stone-900">{{ number_format((float) $total, 2, ',', ' ') }} €</p>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
