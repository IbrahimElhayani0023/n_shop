<x-layouts.app>
    <x-slot:title>Catalogue</x-slot:title>

    <section class="rounded-3xl bg-emerald-800 px-6 py-10 text-white sm:px-10 sm:py-14">
        <div class="max-w-2xl">
            <p class="text-sm font-semibold uppercase tracking-widest text-emerald-100">Boutique en ligne</p>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight sm:text-4xl">Des produits du quotidien, sélectionnés avec soin.</h1>
            <p class="mt-4 text-emerald-50">Découvrez notre catalogue et trouvez l’essentiel pour la maison, le bureau et vos moments de détente.</p>
        </div>
        <form method="GET" action="{{ route('home') }}" class="mt-8 flex flex-col gap-3 sm:flex-row">
            <div class="flex-1">
                <label for="search" class="sr-only">Rechercher un produit</label>
                <input id="search" type="text" name="search" value="{{ $search }}" placeholder="Rechercher un produit..."
                    class="block w-full rounded-xl border-0 px-4 py-3 text-stone-900 shadow-sm ring-1 ring-inset ring-white/20 placeholder:text-stone-400 focus:ring-2 focus:ring-white">
            </div>
            @if ($selectedCategory)
                <input type="hidden" name="category" value="{{ $selectedCategory }}">
            @endif
            <button type="submit" class="rounded-xl bg-white px-6 py-3 text-sm font-semibold text-emerald-900 hover:bg-emerald-50">Rechercher</button>
            @if ($search || $selectedCategory)
                <a href="{{ route('home') }}" class="rounded-xl border border-white/30 px-6 py-3 text-center text-sm font-semibold text-white hover:bg-white/10">Réinitialiser</a>
            @endif
        </form>
    </section>

    <section class="mt-10">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-stone-900">Catalogue</h2>
                <p class="mt-1 text-sm text-stone-600">{{ $products->total() }} produit(s) disponible(s)</p>
            </div>
        </div>

        <div class="mt-6 flex flex-wrap gap-2">
            <a href="{{ route('home', ['search' => $search]) }}"
                class="rounded-full px-4 py-2 text-sm font-medium {{ $selectedCategory === '' ? 'bg-emerald-700 text-white' : 'bg-white text-stone-700 ring-1 ring-stone-200 hover:bg-stone-50' }}">
                Tous
            </a>
            @foreach ($categories as $category)
                <a href="{{ route('home', ['category' => $category->slug, 'search' => $search]) }}"
                    class="rounded-full px-4 py-2 text-sm font-medium {{ $selectedCategory === $category->slug ? 'bg-emerald-700 text-white' : 'bg-white text-stone-700 ring-1 ring-stone-200 hover:bg-stone-50' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @forelse ($products as $product)
                <article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <a href="{{ route('products.show', $product) }}" class="block bg-stone-100">
                        @if ($product->image_path)
                            <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" class="h-52 w-full object-cover">
                        @else
                            <div class="flex h-52 w-full items-center justify-center bg-gradient-to-br from-stone-100 to-stone-200 text-stone-400">
                                <span class="text-sm font-medium">Aucune image</span>
                            </div>
                        @endif
                    </a>
                    <div class="flex flex-1 flex-col p-5">
                        <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">{{ $product->category?->name }}</p>
                        <h3 class="mt-2 text-lg font-semibold text-stone-900">
                            <a href="{{ route('products.show', $product) }}" class="hover:text-emerald-700">{{ $product->name }}</a>
                        </h3>
                        <p class="mt-2 line-clamp-2 text-sm text-stone-600">{{ $product->description }}</p>
                        <div class="mt-5 flex items-center justify-between">
                            <p class="text-lg font-semibold text-stone-900">{{ number_format((float) $product->price, 2, ',', ' ') }} €</p>
                            @if ($product->stock > 0)
                                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">En stock</span>
                            @else
                                <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-medium text-red-700">Rupture de stock</span>
                            @endif
                        </div>
                        <a href="{{ route('products.show', $product) }}" class="mt-5 inline-flex items-center justify-center rounded-lg border border-stone-300 px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">
                            Voir le produit
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-stone-300 bg-white px-6 py-12 text-center">
                    <p class="text-base font-medium text-stone-900">Aucun produit trouvé.</p>
                    <p class="mt-2 text-sm text-stone-600">Essayez une autre recherche ou une autre catégorie.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $products->links() }}
        </div>
    </section>
</x-layouts.app>
