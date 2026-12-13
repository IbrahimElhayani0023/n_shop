<x-layouts.app>
    <x-slot:title>Commande {{ $order->order_number }}</x-slot:title>

    <div class="mb-6">
        <a href="{{ route('admin.orders.index') }}" class="text-sm font-medium text-emerald-700 hover:text-emerald-800">&larr; Retour aux commandes</a>
    </div>

    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-emerald-700">Administration</p>
            <h1 class="mt-2 text-3xl font-semibold text-stone-900">Commande {{ $order->order_number }}</h1>
            <p class="mt-2 text-sm text-stone-600">Passée le {{ $order->created_at->format('d/m/Y à H:i') }}</p>
        </div>
        @php
         $badgeClasses = match ($order->status) {
        'en attente' => 'bg-amber-100 text-amber-800',
        'en cours' => 'bg-blue-100 text-blue-800',
        'terminée' => 'bg-emerald-100 text-emerald-800',
        'annulée' => 'bg-red-100 text-red-800',
        default => 'bg-gray-100 text-gray-800',
        };
        @endphp

         <span class="inline-flex w-fit rounded-full px-4 py-1.5 text-sm font-semibold {{ $badgeClasses }}">
            {{ $order->status }}
        </span> 
    </div>

    <div class="mt-8 grid gap-8 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <div class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
                <div class="border-b border-stone-200 px-6 py-4">
                    <h2 class="text-lg font-semibold text-stone-900">Articles</h2>
                </div>
                <div class="divide-y divide-stone-200">
                    @foreach ($order->items as $item)
                        <div class="flex items-center justify-between gap-4 px-6 py-4">
                            <div>
                                <p class="font-medium text-stone-900">{{ $item->product?->name ?? 'Produit supprimé' }}</p>
                                <p class="text-sm text-stone-500">{{ $item->quantity }} × {{ number_format((float) $item->unit_price, 2, ',', ' ') }} €</p>
                            </div>
                            <p class="font-medium text-stone-900">{{ number_format((float) $item->unit_price * $item->quantity, 2, ',', ' ') }} €</p>
                        </div>
                    @endforeach
                </div>
                <div class="flex items-center justify-between border-t border-stone-200 bg-stone-50 px-6 py-4">
                    <p class="text-base font-semibold text-stone-900">Total</p>
                    <p class="text-base font-semibold text-stone-900">{{ number_format((float) $order->total_amount, 2, ',', ' ') }} €</p>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-stone-900">Mettre à jour le statut</h2>
                <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="mt-4 space-y-4">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label for="status" class="block text-sm font-medium text-stone-700">Statut</label>
                    <select id="status" name="status" class="mt-1 block w-full rounded-lg border-stone-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                        @foreach (\App\Models\Order::STATUSES as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $order->status) === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    </div>
                    <button type="submit" class="w-full rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">Enregistrer</button>
                </form>
            </div>

            <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-stone-900">Client</h2>
                <p class="mt-3 text-sm font-medium text-stone-900">{{ $order->user?->name }}</p>
                <p class="text-sm text-stone-600">{{ $order->user?->email }}</p>
            </div>

            <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-stone-900">Adresse de livraison</h2>
                <p class="mt-3 whitespace-pre-line text-sm text-stone-700">{{ $order->shipping_address }}</p>
            </div>
        </div>
    </div>
</x-layouts.app>
