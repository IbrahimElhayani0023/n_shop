<x-layouts.app>
    <x-slot:title>Commandes</x-slot:title>

    <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-emerald-700">Administration</p>
        <h1 class="mt-2 text-3xl font-semibold text-stone-900">Commandes</h1>
        <p class="mt-2 text-sm text-stone-600">Suivez et gérez les commandes clients.</p>
    </div>

    <div class="mt-8 overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-stone-200">
                <thead class="bg-stone-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Numéro</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Client</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Statut</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-stone-500">Total</th>
                        <th class="px-6 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    @forelse ($orders as $order)
                        <tr>
                            <td class="px-6 py-4 text-sm font-medium text-stone-900">{{ $order->order_number }}</td>
                            <td class="px-6 py-4 text-sm text-stone-700">
                                <p>{{ $order->user?->name }}</p>
                                <p class="text-stone-500">{{ $order->user?->email }}</p>
                            </td>
                            <td class="px-6 py-4 text-sm text-stone-600">{{ $order->created_at->format('d/m/Y H:i') }}</td>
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
                            <td class="px-6 py-4 text-right text-sm">
                                <a href="{{ route('admin.orders.show', $order) }}" class="font-medium text-emerald-700 hover:text-emerald-800">Voir</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-stone-600">Aucune commande pour le moment.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-stone-200 px-6 py-4">
            {{ $orders->links() }}
        </div>
    </div>
</x-layouts.app>
