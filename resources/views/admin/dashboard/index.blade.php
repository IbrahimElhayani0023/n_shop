<x-layouts.app>
    <x-slot:title>Tableau de bord</x-slot:title>

    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-emerald-700">Administration</p>
            <h1 class="mt-2 text-3xl font-semibold text-stone-900">Tableau de bord</h1>
            <p class="mt-2 text-sm text-stone-600">Vue d’ensemble de votre boutique.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.products.create') }}" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">Nouveau produit</a>
            <a href="{{ route('admin.categories.create') }}" class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-50">Nouvelle catégorie</a>
        </div>
    </div>

    <div class="mt-8 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-stone-500">Chiffre d'affaires</p>
            <p class="mt-3 text-3xl font-semibold text-stone-900">{{ number_format($revenue, 2, ',', ' ') }} €</p>
        </div>
        <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-stone-500">Commandes</p>
            <p class="mt-3 text-3xl font-semibold text-stone-900">{{ $ordersCount }}</p>
        </div>
        <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-stone-500">Produits</p>
            <p class="mt-3 text-3xl font-semibold text-stone-900">{{ $productsCount }}</p>
        </div>
        <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-stone-500">Clients</p>
            <p class="mt-3 text-3xl font-semibold text-stone-900">{{ $clientsCount }}</p>
        </div>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-3">
        <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-stone-900">Accès rapide</h2>
            <div class="mt-4 space-y-3">
                <a href="{{ route('admin.categories.index') }}" class="flex items-center justify-between rounded-xl border border-stone-200 px-4 py-3 text-sm font-medium text-stone-700 hover:bg-stone-50">
                    <span>Gérer les catégories</span>
                    <span>&rarr;</span>
                </a>
                <a href="{{ route('admin.products.index') }}" class="flex items-center justify-between rounded-xl border border-stone-200 px-4 py-3 text-sm font-medium text-stone-700 hover:bg-stone-50">
                    <span>Gérer les produits</span>
                    <span>&rarr;</span>
                </a>
                <a href="{{ route('admin.orders.index') }}" class="flex items-center justify-between rounded-xl border border-stone-200 px-4 py-3 text-sm font-medium text-stone-700 hover:bg-stone-50">
                    <span>Gérer les commandes</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm lg:col-span-2">
            <div class="flex items-center justify-between border-b border-stone-200 px-6 py-4">
                <h2 class="text-lg font-semibold text-stone-900">Commandes récentes</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-sm font-medium text-emerald-700 hover:text-emerald-800">Voir tout</a>
            </div>
            @if ($recentOrders->isEmpty())
                <p class="px-6 py-8 text-sm text-stone-600">Aucune commande pour le moment.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-stone-200">
                        <thead class="bg-stone-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Commande</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Client</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Statut</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-stone-500">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200">
                            @foreach ($recentOrders as $order)
                                <tr>
                                    <td class="px-6 py-4 text-sm">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="font-medium text-emerald-700 hover:text-emerald-800">{{ $order->order_number }}</a>
                                        <p class="text-stone-500">{{ $order->created_at->format('d/m/Y') }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-stone-700">{{ $order->user?->name }}</td>
                                    <td class="px-6 py-4 text-sm">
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
                                    </td>
                                    <td class="px-6 py-4 text-right text-sm font-medium text-stone-900">{{ number_format((float) $order->total_amount, 2, ',', ' ') }} €</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
