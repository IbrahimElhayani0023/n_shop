<x-layouts.app>
    <x-slot:title>Mes commandes</x-slot:title>

    <div class="flex items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-semibold text-stone-900">Mes commandes</h1>
            <p class="mt-2 text-sm text-stone-600">Retrouvez l’historique de vos commandes.</p>
        </div>
    </div>

    <div class="mt-8 overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
        @if ($orders->isEmpty())
            <div class="px-6 py-12 text-center">
                <p class="text-base font-medium text-stone-900">Vous n’avez pas encore passé de commande.</p>
                <a href="{{ route('home') }}" class="mt-4 inline-flex rounded-lg bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">Découvrir le catalogue</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200">
                    <thead class="bg-stone-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Numéro</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Statut</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-stone-500">Total</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200 bg-white">
                        @foreach ($orders as $order)
                            <tr>
                                <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-stone-900">{{ $order->order_number }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-stone-600">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm">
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
                                <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium text-stone-900">{{ number_format((float) $order->total_amount, 2, ',', ' ') }} €</td>
                                <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
                                    <a href="{{ route('orders.show', $order) }}" class="font-medium text-emerald-700 hover:text-emerald-800">Voir</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-stone-200 px-6 py-4">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</x-layouts.app>
