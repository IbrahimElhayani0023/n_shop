<x-layouts.app>
    <x-slot:title>Modifier la catégorie</x-slot:title>

    <div class="mb-6">
        <a href="{{ route('admin.categories.index') }}" class="text-sm font-medium text-emerald-700 hover:text-emerald-800">&larr; Retour aux catégories</a>
    </div>

    <div class="max-w-2xl rounded-2xl border border-stone-200 bg-white p-8 shadow-sm">
        <h1 class="text-2xl font-semibold text-stone-900">Modifier la catégorie</h1>
        <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="mt-6 space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label for="name" class="block text-sm font-medium text-stone-700">Nom</label>
                <input id="name" name="name" type="text" value="{{ old('name', $category->name) }}" required class="mt-1 block w-full rounded-lg border-stone-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
            </div>
            <div>
                <label for="description" class="block text-sm font-medium text-stone-700">Description</label>
                <textarea id="description" name="description" rows="4" class="mt-1 block w-full rounded-lg border-stone-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">{{ old('description', $category->description) }}</textarea>
            </div>
            <div class="flex items-center gap-3">
                <button type="submit" class="rounded-lg bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">Mettre à jour</button>
                <a href="{{ route('admin.categories.index') }}" class="text-sm font-medium text-stone-600 hover:text-stone-900">Annuler</a>
            </div>
        </form>
    </div>
</x-layouts.app>
