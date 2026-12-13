<x-layouts.app>
    <x-slot:title>Modifier le produit</x-slot:title>

    <div class="mb-6">
        <a href="{{ route('admin.products.index') }}" class="text-sm font-medium text-emerald-700 hover:text-emerald-800">&larr; Retour aux produits</a>
    </div>

    <div class="max-w-3xl rounded-2xl border border-stone-200 bg-white p-8 shadow-sm">
        <h1 class="text-2xl font-semibold text-stone-900">Modifier le produit</h1>
        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="mt-6 space-y-5">
            @csrf
            @method('PUT')
            <div class="grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="name" class="block text-sm font-medium text-stone-700">Nom</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $product->name) }}" required class="mt-1 block w-full rounded-lg border-stone-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                </div>
                <div>
                    <label for="category_id" class="block text-sm font-medium text-stone-700">Catégorie</label>
                    <select id="category_id" name="category_id" required class="mt-1 block w-full rounded-lg border-stone-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="price" class="block text-sm font-medium text-stone-700">Prix (€)</label>
                    <input id="price" name="price" type="number" step="0.01" min="0.01" value="{{ old('price', $product->price) }}" required class="mt-1 block w-full rounded-lg border-stone-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                </div>
                <div>
                    <label for="stock" class="block text-sm font-medium text-stone-700">Stock</label>
                    <input id="stock" name="stock" type="number" min="0" value="{{ old('stock', $product->stock) }}" required class="mt-1 block w-full rounded-lg border-stone-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                </div>
                <div>
                    <label for="image" class="block text-sm font-medium text-stone-700">Image</label>
                    <input id="image" name="image" type="file" accept="image/*" class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                    @if ($product->image_path)
                        <p class="mt-2 text-xs text-stone-500">Image actuelle conservée si vous n’en choisissez pas une nouvelle.</p>
                    @endif
                </div>
                <div class="sm:col-span-2">
                    <label for="description" class="block text-sm font-medium text-stone-700">Description</label>
                    <textarea id="description" name="description" rows="5" required class="mt-1 block w-full rounded-lg border-stone-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">{{ old('description', $product->description) }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="inline-flex items-center gap-2 text-sm text-stone-700">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" class="rounded border-stone-300 text-emerald-700 focus:ring-emerald-600" @checked(old('is_active', $product->is_active))>
                        Produit actif (visible dans le catalogue)
                    </label>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <button type="submit" class="rounded-lg bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">Mettre à jour</button>
                <a href="{{ route('admin.products.index') }}" class="text-sm font-medium text-stone-600 hover:text-stone-900">Annuler</a>
            </div>
        </form>
    </div>
</x-layouts.app>
