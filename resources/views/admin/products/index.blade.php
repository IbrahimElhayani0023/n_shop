<x-layouts.app>
    <x-slot:title>Produits</x-slot:title>

    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-emerald-700">Administration</p>
            <h1 class="mt-2 text-3xl font-semibold text-stone-900">Produits</h1>
        </div>
        <a href="{{ route('admin.products.create') }}" class="inline-flex rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">Nouveau produit</a>
    </div>

    <div class="mt-8 overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-stone-200">
                <thead class="bg-stone-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Produit</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Catégorie</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Prix</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Stock</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Statut</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-stone-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    @forelse ($products as $product)
                        <tr>
                            <td class="px-6 py-4 text-sm">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 overflow-hidden rounded-lg bg-stone-100">
                                        @if ($product->image_path)
                                            <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-medium text-stone-900">{{ $product->name }}</p>
                                        <p class="text-stone-500">{{ $product->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-stone-600">{{ $product->category?->name }}</td>
                            <td class="px-6 py-4 text-sm text-stone-600">{{ number_format((float) $product->price, 2, ',', ' ') }} €</td>
                            <td class="px-6 py-4 text-sm text-stone-600">{{ $product->stock }}</td>
                            <td class="px-6 py-4 text-sm">
                                @if ($product->is_active)
                                    <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Actif</span>
                                @else
                                    <span class="inline-flex rounded-full bg-stone-100 px-3 py-1 text-xs font-semibold text-stone-700">Inactif</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right text-sm">
                                <div class="inline-flex items-center gap-3">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="font-medium text-emerald-700 hover:text-emerald-800">Modifier</a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Supprimer ce produit ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-medium text-red-600 hover:text-red-800">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-stone-600">Aucun produit pour le moment.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-stone-200 px-6 py-4">
            {{ $products->links() }}
        </div>
    </div>
</x-layouts.app>
