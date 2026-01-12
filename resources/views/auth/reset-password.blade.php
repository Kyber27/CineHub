<x-layout.guest>
    <div class="mx-auto max-w-xl">
        <div class="bg-gray-800 border border-gray-700 rounded-2xl p-8 shadow-md mt-10">
            <div class="p-4 sm:p-7">
                <div class="text-center">
                    <h1 class="block text-2xl font-bold text-gray-800 dark:text-white">Initialisation du mot de passe</h1>
                    <p class="mt-2 text-sm text-gray-600 dark:text-neutral-400">
                        Choisissez un nouveau mot de passe pour sécuriser votre compte.
                    </p>
                </div>

                <!-- Form -->
                <form class="login-form" action="{{ route('password.store') }}" method="post">
                    @csrf
                    <!-- Password Reset Token -->
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">
                    <input type="hidden" name="email" value="{{ request()->query('email') }}">

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-200 mb-2">Mot de passe</label>
                        <input id="password"
                               class="w-full bg-gray-900 border border-gray-600 rounded-lg text-gray-200 px-3 py-2
                                      focus:outline-none focus:ring-2 focus:ring-pink-400"
                               type="password"
                               name="password"
                               required/>
                    </div>

                    <!-- Confirm Password -->
                    <div class="mt-4">
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-200 mb-2">Confirmation mot de passe</label>
                        <input id="password_confirmation"
                               class="w-full bg-gray-900 border border-gray-600 rounded-lg text-gray-200 px-3 py-2
                                      focus:outline-none focus:ring-2 focus:ring-pink-400"
                               type="password"
                               name="password_confirmation"
                               required/>
                    </div>

                    <!-- Submit -->
                    <div class="text-center mt-6">
                        <button type="submit"
                                class="bg-gray-900 border-2 py-2 px-6 rounded-full border-gray-500 text-pink-300 font-semibold
                                       hover:border-gray-600 hover:text-pink-400 transition">
                            {{ __('Valider') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout.guest>
