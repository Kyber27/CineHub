<x-layout.app>
    <section class="text-white mx-auto max-w-3xl mt-10 px-6 mb-5">
        <div class="mb-6">
            <h1 class="text-4xl mb-4 text-pink-400 font-extrabold">Modifier mon profil</h1>
            <p class="text-gray-300">Gérez vos informations personnelles et votre sécurité.</p>
            <div class="mt-4">
                <a href="{{ route('profil.show') }}"
                   class="text-pink-400 hover:text-pink-300 font-medium">
                    ← Retour au profil
                </a>
            </div>
        </div>
        <div class="space-y-8">
            <div class="bg-gray-800 border border-gray-700 rounded-lg p-6 shadow-lg">
                <h2 class="text-2xl mb-4 text-pink-300 font-semibold">Informations personnelles</h2>
                <form method="POST" action="{{ route('profil.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label for="name" class="block mb-2 font-medium text-gray-200">Nom complet</label>
                            <input type="text"
                                   name="name"
                                   id="name"
                                   value="{{ old('name', $user->name) }}"
                                   class="w-full p-3 bg-gray-900 border border-gray-600 rounded-lg text-white placeholder-gray-400
                                          focus:outline-none focus:ring-2 focus:ring-pink-400">
                        </div>
                        <div>
                            <label for="email" class="block mb-2 font-medium text-gray-200">Adresse mail</label>
                            <input id="email"
                                   type="email"
                                   name="email"
                                   value="{{ old('email', $user->email) }}"
                                   class="w-full p-3 bg-gray-900 border border-gray-600 rounded-lg text-white placeholder-gray-400
                                          focus:outline-none focus:ring-2 focus:ring-pink-400"
                                   required>
                            @if($user->email_verified_at && old('email', $user->email) !== $user->getOriginal('email'))
                                <p class="mt-1 text-sm text-amber-400">
                                    ⚠️ Si vous changez votre email, votre login sera modifié.
                                </p>
                            @endif
                            @error('email')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end">
                        <button type="submit"
                                class="bg-pink-500 hover:bg-pink-600 text-white font-semibold py-2 px-6 rounded-lg transition duration-200">
                            <i class="fa-solid fa-floppy-disk"></i> Enregistrer
                        </button>
                    </div>
                </form>
            </div>
            <div id="password" class="bg-gray-800 border border-gray-700 rounded-lg p-6 shadow-lg">
                <h2 class="text-2xl mb-4 text-pink-300 font-semibold">Changer le mot de passe</h2>
                <form method="POST" action="{{ route('profil.password.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label class="block mb-2 font-medium text-gray-200" for="current_password">Mot de passe
                                actuel</label>
                            <input id="current_password"
                                   type="password"
                                   name="current_password"
                                   class="w-full p-3 bg-gray-900 border border-gray-600 rounded-lg text-white placeholder-gray-400
                                          focus:outline-none focus:ring-2 focus:ring-pink-400"
                                   required>
                        </div>
                        <div>
                            <label class="block mb-2 font-medium text-gray-200" for="password">Nouveau mot de
                                passe</label>
                            <input id="password"
                                   type="password"
                                   name="password"
                                   minlength="8"
                                   class="w-full p-3 bg-gray-900 border border-gray-600 rounded-lg text-white placeholder-gray-400
                                          focus:outline-none focus:ring-2 focus:ring-pink-400"
                                   required>
                        </div>
                        <div>
                            <label class="block mb-2 font-medium text-gray-200" for="password_confirmation">Confirmer le
                                mot de passe</label>
                            <input id="password_confirmation"
                                   type="password"
                                   name="password_confirmation"
                                   class="w-full p-3 bg-gray-900 border border-gray-600 rounded-lg text-white placeholder-gray-400
                                          focus:outline-none focus:ring-2 focus:ring-pink-400"
                                   required>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <button type="submit"
                                class="bg-pink-500 hover:bg-pink-600 text-white font-semibold py-2 px-6 rounded-lg transition duration-200">
                            <i class="fa-solid fa-key"></i> Mettre à jour le mot de passe
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </section>
</x-layout.app>
