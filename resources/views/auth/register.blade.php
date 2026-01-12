<x-layout.guest>
    <section class="max-w-7xl mx-auto px-6 mt-10 mb-10">
        <div class="bg-gray-800 border border-gray-700 rounded-2xl p-8 shadow-md">

            <!-- Gestion des erreurs -->
            @if ($errors->any())
                <div class="alert alert-danger font-bold mt-4 p-2 w-2/3 mx-auto form-control border-2 rounded-xl border-red-700 bg-red-400">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <h1 class="text-4xl mb-6 text-pink-400 font-extrabold text-center">Inscription</h1>
            <p class="mb-6 text-sm text-gray-300 text-center">
                Déjà inscrit ?
                <a class="text-pink-300 hover:underline font-medium"
                   href="{{route('login')}}">
                    Connectez-vous ici
                </a>
            </p>

            <!-- Form -->
            <form method="POST" action="{{ route('register') }}" class="space-y-6">
                @csrf

                <!-- prénom -->
                <div>
                    <label for="prenom" class="block text-sm font-medium text-gray-200 mb-2">Prénom</label>
                    <input id="prenom"
                           class="w-full bg-gray-900 border border-gray-600 rounded-lg text-gray-200 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-pink-400"
                           type="text"
                           name="prenom"
                           value="{{ old('prenom') }}"
                           required autofocus/>
                </div>
                <!-- nom -->
                <div>
                    <label for="nom" class="block text-sm font-medium text-gray-200 mb-2">Nom</label>
                    <input id="nom"
                           class="w-full bg-gray-900 border border-gray-600 rounded-lg text-gray-200 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-pink-400"
                           type="text"
                           name="nom"
                           value="{{ old('nom') }}"
                           required autofocus/>
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-200 mb-2">Adresse mail</label>
                    <input id="email"
                           class="w-full bg-gray-900 border border-gray-600 rounded-lg text-gray-200 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-pink-400"
                           type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required/>
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-200 mb-2">Mot de passe</label>
                    <input id="password"
                           class="w-full bg-gray-900 border border-gray-600 rounded-lg text-gray-200 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-pink-400"
                           type="password"
                           name="password"
                           required autocomplete="new-password"/>
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-200 mb-2">Confirmer le mot de passe</label>
                    <input id="password_confirmation"
                           class="w-full bg-gray-900 border border-gray-600 rounded-lg text-gray-200 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-pink-400"
                           type="password"
                           name="password_confirmation"
                           required/>
                </div>

                <!-- Submit -->
                <div class="text-center">
                    <button type="submit"
                            class="bg-gray-900 border-2 py-2 px-6 rounded-full border-gray-500 text-pink-300 font-semibold hover:border-gray-600 hover:text-pink-400 transition">
                        S’inscrire
                    </button>
                </div>
            </form>
            <!-- End Form -->
        </div>
    </section>
</x-layout.guest>
