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

    <form action="{{ route('film.update', $film->id) }}" method="POST" class="justify-center align-center flex flex-col gap-2" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label for="titre" class="mt-4 form-label w-2/3 mx-auto">Titre :</label>
        <input type="text" class="p-2 w-2/3 mx-auto form-control border-1 user-invalid:border-red-500 rounded-xl border-gray-700 bg-gray-800" id="titre" name="titre"
               value="{{ old('titre', $film->titre) }}" required>

        <label for="date_sortie" class="mt-4 w-2/3 mx-auto form-label">Date de sortie :</label>
        <input type="date" class="p-2 w-2/3 mx-auto form-control border-2 user-invalid:border-red-500 rounded-xl border-gray-700 bg-gray-800" id="date_sortie" name="date_sortie"
               value="{{ old('date_sortie', $film->date_sortie->format('Y-m-d')) }}" required>

        <label for="duree" class="mt-4 w-2/3 mx-auto form-label">Durée (minutes) :</label>
        <input type="text" class="p-2 w-2/3 mx-auto form-control border-2 user-invalid:border-red-500 rounded-xl border-gray-700 bg-gray-800" id="duree" name="duree"
               value="{{ old('duree', $film->duree) }}" required>

        <label for="synopsis" class="mt-4 w-2/3 mx-auto form-label">Synopsis :</label>
        <textarea class="p-2 w-2/3 mx-auto form-control border-2 user-invalid:border-red-500 rounded-xl border-gray-700 bg-gray-800" id="synopsis" name="synopsis"
                  required>{{ old('synopsis', $film->synopsis) }}</textarea>

        <label for="note" class="mt-4 w-2/3 mx-auto form-label">Note :</label>
        <input type="text" class="p-2 w-2/3 mx-auto form-control border-2 user-invalid:border-red-500 rounded-xl border-gray-700 bg-gray-800" id="note" name="note"
               value="{{ old('note', $film->note) }}" required>

        <label class="mt-4 w-2/3 mx-auto form-label font-bold">Genres :</label>
        <div class="w-2/3 mx-auto grid grid-cols-2 md:grid-cols-3 gap-2 p-4 border-2 border-gray-700 bg-gray-900 rounded-xl">
            @foreach($genres as $genre)
                <div class="flex items-center gap-2">
                    <input type="checkbox"
                           name="genres[]"
                           value="{{ $genre->id }}"
                           id="genre_{{ $genre->id }}"
                           {{ $film->genres->contains($genre->id) ? 'checked' : '' }}
                           class="rounded border-gray-700 text-pink-500 focus:ring-pink-500">
                    <label for="genre_{{ $genre->id }}" class="text-sm text-gray-300 cursor-pointer">
                        {{ $genre->name }}
                    </label>
                </div>
            @endforeach
        </div>

        <label class="mt-4 w-2/3 mx-auto">Nouvelle affiche :</label>
        <input type="file" name="media_file"
               class="p-2 w-2/3 mx-auto form-control border-2 rounded-xl bg-gray-800 text-white">

        @if($film->affiche)
            <div class="mx-auto mt-4 text-center">
                <p class="text-xs text-gray-500 mb-2">Affiche actuelle :</p>
                <img src="{{ asset($film->affiche) }}" class="w-48 mx-auto rounded-lg shadow-lg">
            </div>
        @endif

        <button type="submit" class="w-52 mx-auto mt-8 bg-gray-900 border-2 py-2 px-4 rounded-full border-gray-500 hover:border-pink-300 hover:text-white transition-all text-pink-300 font-bold">
            Mettre à jour
        </button>
    </form>
</x-layout.app>
