<x-layouts.app>
    <x-slot:title>Catégories</x-slot:title>

    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-emerald-700">Administration</p>
            <h1 class="mt-2 text-3xl font-semibold text-stone-900">Catégories</h1>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="inline-flex rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">Nouvelle catégorie</a>
    </div>

    <div class="mt-8 overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-stone-200">
                <thead class="bg-stone-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Nom</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Slug</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Produits</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-stone-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    @forelse ($categories as $category)
                        <tr>
                            <td class="px-6 py-4 text-sm font-medium text-stone-900">{{ $category->name }}</td>
                            <td class="px-6 py-4 text-sm text-stone-600">{{ $category->slug }}</td>
                            <td class="px-6 py-4 text-sm text-stone-600">{{ $category->products_count }}</td>
                            <td class="px-6 py-4 text-right text-sm">
                                <div class="inline-flex items-center gap-3">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="font-medium text-emerald-700 hover:text-emerald-800">Modifier</a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Supprimer cette catégorie ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-medium text-red-600 hover:text-red-800">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-sm text-stone-600">Aucune catégorie pour le moment.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-stone-200 px-6 py-4">
            {{ $categories->links() }}
        </div>
    </div>
</x-layouts.app>
