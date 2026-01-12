<x-layout.guest>
    @if ($errors->any())
        <div class="alert alert-danger font-bold mt-4 p-2 w-2/3 mx-auto form-control border-2 rounded-xl border-red-700 bg-red-400">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="mx-auto max-w-xl">
        <div class="bg-gray-800 border border-gray-700 rounded-2xl p-8 shadow-md mt-10">
            <div class="p-4 sm:p-7">
                <div class="text-center">
                    <h1 class="block text-2xl font-bold text-gray-800 dark:text-white">Mot de passe oublié</h1>
                    <p class="mt-2 text-sm text-gray-600 dark:text-neutral-400">
                        Mot de passe oublié ? Pas de problème.
                        Indiquez votre adresse mail et nous vous transmettrons un lien pour en choisir un nouveau.
                    </p>
                </div>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="grid gap-y-4 p-4 sm:p-7">
                    <!-- Form Group -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-200 mb-2">Adresse mail</label>
                        <input id="email"
                               class="w-full bg-gray-900 border border-gray-600 rounded-lg text-gray-200 px-3 py-2
                                      focus:outline-none focus:ring-2 focus:ring-pink-400"
                               type="email" name="email" value="{{ old('email') }}" required autofocus/>
                    </div>
                    <!-- End Form Group -->

                    <div class="text-center">
                        <button type="submit"
                                class="bg-gray-900 border-2 py-2 px-6 rounded-full border-gray-500 text-pink-300 font-semibold
                                       hover:border-gray-600 hover:text-pink-400 transition">
                            Envoyer le mail de réinitialisation
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-layout.guest>
