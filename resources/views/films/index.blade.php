<x-layout.app>
    <section class="max-w-7xl mx-auto px-6 mt-10 mb-10">
        <div class="flex gap-25 ">
            <form action="{{route('film.index')}}">
                <div class="text-pink-300 bg-gray-800 w-max pl-10 mb-4 p-4 mt-4 flex items-center gap-3 border border-gray-200 pb-4 dark:border-gray-700 rounded-2xl">
                    <label for="titre" class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                        Titre : </label>
                    <input class="focus:decoration-0 bg-gray-900 border-1 border-gray-600 rounded-lg" name="titre" id="titre">
                    <label for="titre" class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                        Durée : </label>
                    <input class="bg-gray-900 border-1 border-gray-600 rounded-lg" name="duree" id="duree">
                    <label for="titre" class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                        Note : </label>
                    <input class="bg-gray-900 border-1 border-gray-600 rounded-lg" name="note" id="note">
                    <button type="submit"
                            class="bg-gray-900 border-2 py-2 px-4 rounded-full border-gray-500 hover:border-gray-600"
                    >
                        Filtrer
                    </button>
                </div>
            </form>
            @can('create', App\Models\Film::class)
                <a href="{{route("film.create")}}">
                    <button class="bg-gray-900 border-2 mb-4 p-4 mt-4 rounded-full border-gray-500 hover:border-gray-600">
                        Ajouter un film
                    </button>
                </a>
            @endcan
        </div>

        <h1 class="text-5xl mb-10 text-pink-400 font-extrabold text-center">Nos films</h1>

        <p class="mb-10 text-xl text-gray-300 text-center">
            Parcourez notre sélection de films
        </p>

        @if(!empty($films))
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($films as $f)
                    <x-film :film="$f" />
                @endforeach
            </div>
        @else
            <h3 class="text-center text-gray-300 text-xl">Aucun film disponible pour le moment</h3>
        @endif
    </section>
</x-layout.app>
