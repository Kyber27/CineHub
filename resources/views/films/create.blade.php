<x-layout.app>
    @if ($errors->any())
        <div class="alert alert-danger font-bold mt-4 p-2 w-2/3 mx-auto form-control border-2 rounded-xl border-red-700 bg-red-400">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="max-w-[85rem] px-4 py-10 sm:px-6 lg:px-8 lg:py-14 mx-auto">
        <div class="max-w-xl mx-auto">
            <div class="text-center">
                <h1 class="text-3xl font-bold text-gray-800 sm:text-4xl dark:text-white">
                    Création d'un film
                </h1>
                <p class="mt-2 text-gray-600 dark:text-gray-400">
                    Remplissez les informations ci-dessous pour ajouter un nouveau film.
                </p>
            </div>
            <div class="mt-12">
                <form action="{{ route('film.store') }}" method="POST" class="space-y-6" enctype="multipart/form-data">
                    @csrf

                    <div>
                        <label for="titre" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Titre</label>
                        <input type="text" name="titre" id="titre"
                               value="{{ old('titre') }}"
                               class="mt-1 p-5 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm dark:bg-gray-800 dark:text-white">
                    </div>

                    <div>
                        <label for="date_sortie" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Date de sortie</label>
                        <input type="date" name="date_sortie" id="date_sortie"
                               value="{{ old('date_sortie') }}"
                               class="mt-1 p-3 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm dark:bg-gray-800 dark:text-white">
                    </div>

                    <div>
                        <label for="synopsis" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Synopsis</label>
                        <textarea name="synopsis" id="synopsis" rows="4"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm dark:bg-gray-800 dark:text-white">{{ old('synopsis') }}</textarea>
                    </div>

                    <div>
                        <label for="duree" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Durée (minutes)</label>
                        <input type="number" name="duree" id="duree"
                               value="{{ old('duree') }}"
                               class="mt-1 p-3 block w-full rounded-md border-gray-300 shadow-sm  sm:text-sm dark:bg-gray-800 dark:text-white">
                    </div>

                    <div>
                        <label for="note" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Note (0-5)</label>
                        <input type="number" name="note" id="note"
                               step="0.01" min="0" max="5"
                               value="{{ old('note') }}"
                               class="mt-1 p-5 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm dark:bg-gray-800 dark:text-white">
                    </div>

                    {{-- AJOUT DE LA SECTION GENRES --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Genres</label>
                        <div class="grid grid-cols-2 gap-2 p-4 bg-gray-800 rounded-md border border-gray-700">
                            @foreach($genres as $genre)
                                <div class="flex items-center">
                                    <input type="checkbox" name="genres[]" value="{{ $genre->id }}" id="genre_{{ $genre->id }}"
                                           {{ is_array(old('genres')) && in_array($genre->id, old('genres')) ? 'checked' : '' }}
                                           class="rounded border-gray-600 text-pink-500 focus:ring-pink-500 bg-gray-700">
                                    <label for="genre_{{ $genre->id }}" class="ml-2 text-sm text-gray-300 cursor-pointer">
                                        {{ $genre->name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label for="media_file" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Affiche du film (image)
                        </label>
                        <input type="file" name="media_file" id="media_file"
                               class="mt-1 p-3 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-800 dark:text-white">
                    </div>

                    <div class="text-center">
                        <button type="submit"
                                class="inline-flex items-center px-6 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-pink-500 focus:outline-none focus:ring-2">
                            Créer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout.app>
