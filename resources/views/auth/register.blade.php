<x-layouts.app>
    <x-slot:title>Inscription</x-slot:title>

    <div class="mx-auto max-w-md">
        <div class="rounded-2xl border border-stone-200 bg-white p-8 shadow-sm">
            <h1 class="text-2xl font-semibold text-stone-900">Créer un compte</h1>
            <p class="mt-2 text-sm text-stone-600">Rejoignez N Shop pour passer vos commandes en toute simplicité.</p>

            <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-stone-700">Nom</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                        class=" p-2 mt-1 block w-full rounded-lg border-stone-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-stone-700">Adresse e-mail</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required
                        class="p-2 mt-1 block w-full rounded-lg border-stone-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-stone-700">Mot de passe</label>
                    <input id="password" name="password" type="password" required
                        class="p-2 mt-1 block w-full rounded-lg border-stone-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-stone-700">Confirmer le mot de passe</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required
                        class="p-2 mt-1 block w-full rounded-lg border-stone-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                </div>

                <button type="submit" class="w-full rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">
                    S'inscrire
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-stone-600">
                Déjà inscrit ?
                <a href="{{ route('login') }}" class="font-medium text-emerald-700 hover:text-emerald-800">Se connecter</a>
            </p>
        </div>
    </div>
</x-layouts.app>
