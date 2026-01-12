<x-layout.guest>
    <div class="mx-auto max-w-xl">
        @if ($errors->any())
            <div class="alert alert-danger font-bold mt-4 p-2 w-2/3 mx-auto form-control border-2 rounded-xl border-red-700 bg-red-400">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div
            class="mt-7 rounded-xl shadow-2xs bg-gray-800 border border-gray-700">
            <div class="p-4 sm:p-7">
                <div class="text-center">
                    <h1 class="text-4xl mb-6 text-pink-400 font-extrabold text-center">Connexion</h1>
                    <p class="my-2 text-sm text-gray-300">
                        Pas encore inscrit ?
                        <a class="text-pink-300 decoration-2 hover:underline focus:outline-hidden focus:underline font-medium"
                           href="{{route('register')}}">
                            Inscrivez-vous ici
                        </a>
                    </p>
                </div>
                <!-- Form -->
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="grid gap-y-4">
                        <!-- Form Group -->
                        <div>
                            <label class="block text-sm font-medium text-gray-200 mb-2" for="email">Adresse mail</label>
                            <input id="email"
                                     class="w-full bg-gray-900 border border-gray-600 rounded-lg text-gray-200 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-pink-400"
                                     type="email" name="email" value="{{old('email')}}" required/>
                        </div>
                        <!-- End Form Group -->
                        <!-- Form Group -->
                        <div>
                            <div class="flex flex-wrap justify-between items-center gap-2 mb-3 ">
                                <label class="block text-sm font-medium text-gray-200" for="password">Mot de passe</label>
                                <a class="inline-flex items-center gap-x-1 text-sm text-pink-300 decoration-2 hover:underline focus:outline-hidden focus:underline font-medium "
                                   href="{{route('password.request')}}">Mot de passe oublié ?</a>
                            </div>

                            <input id="password"
                                     class="w-full bg-gray-900 border border-gray-600 rounded-lg text-gray-200 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-pink-400"
                                     type="password"
                                     name="password"
                                     required/>

                        </div>
                        <!-- End Form Group -->

                        <!-- Checkbox -->
                        <div class="flex items-center">
                            <div class="flex">
                                <input id="remember-me"
                                         class="shrink-0 mt-0.5 border-gray-200 rounded-sm text-pink-300"
                                         name="remember-me" type="checkbox"/>
                            </div>
                            <div class="ms-3">
                                <label for="remember-me" class="dark:text-white">Rester connecté</label>
                            </div>
                        </div>
                        <!-- End Checkbox -->

                        <button type="submit"
                                class="bg-gray-900 border-2 py-2 px-6 rounded-full border-gray-500 text-pink-300 font-semibold hover:border-gray-600 hover:text-pink-400 transition">
                            {{ __('Se connecter') }}
                        </button>
                    </div>
                </form>
                <!-- End Form -->
            </div>
        </div>
    </div>
</x-layout.guest>
