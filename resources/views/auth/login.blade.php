<x-layouts.app>
    <x-slot:title>Connexion</x-slot:title>

    <div class="mx-auto max-w-md">
        <div class="rounded-2xl border border-stone-200 bg-white p-8 shadow-sm">
            <h1 class="text-2xl font-semibold text-stone-900">Connexion</h1>
            <p class="mt-2 text-sm text-stone-600">Accédez à votre compte pour gérer votre panier et vos commandes.</p>

            <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-stone-700">Adresse e-mail</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                        class="p-2 mt-1 block w-full rounded-lg border-stone-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-stone-700">Mot de passe</label>
                    <input id="password" name="password" type="password" required
                        class="p-2 mt-1 block w-full rounded-lg border-stone-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                </div>

                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center gap-2 text-sm text-stone-600">
                        <input type="checkbox" name="remember" value="1" class="rounded border-stone-300 text-emerald-700 focus:ring-emerald-600" {{ old('remember') ? 'checked' : '' }}>
                        Se souvenir de moi
                    </label>
                </div>

                <button type="submit" class="w-full rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">
                    Se connecter
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-stone-600">
                Pas encore de compte ?
                <a href="{{ route('register') }}" class="font-medium text-emerald-700 hover:text-emerald-800">S'inscrire</a>
            </p>
        </div>
    </div>
</x-layouts.app>
