<x-layout.app>
    <div>
        @if($success)
            <div class="font-bold mt-4 p-2 w-2/3 mx-auto form-control border-2 rounded-xl border-emerald-700 bg-emerald-400">
                {{$success}}
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger font-bold mt-4 p-2 w-2/3 mx-auto form-control border-2 rounded-xl border-red-700 bg-red-400">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <section class="max-w-6xl mx-auto px-6 mt-10 mb-10">
        <div class="bg-gray-800 border border-gray-700 rounded-xl p-8 shadow-lg text-white flex flex-col sm:flex-row gap-8">

            {{-- AFFICHAGE DE L'AFFICHE PRINCIPALE --}}
            <div class="sm:w-1/3">
                @if($film->medias->isNotEmpty())
                    @php $affiche = $film->medias->first(); @endphp

                    @if(Str::contains($affiche->type, 'image'))
                        <img src="{{ asset($affiche->url) }}" alt="Affiche de {{ $film->titre }}" class="w-full h-auto object-cover rounded-md">
                    @endif

                    @if(Str::contains($affiche->type, 'video'))
                        <video controls class="w-full rounded-md">
                            <source src="{{ asset($affiche->url) }}" type="{{ $affiche->type }}">
                            Votre navigateur ne supporte pas la vidéo.
                        </video>
                    @endif

                    @if(Str::contains($affiche->type, 'pdf'))
                        <a href="{{ asset($affiche->url) }}" target="_blank" class="block text-center bg-gray-900 border border-gray-600 p-4 rounded-lg">
                            📄 Voir le PDF
                        </a>
                    @endif
                @else
                    <p class="text-gray-400">Aucune affiche disponible.</p>
                @endif
            </div>

            {{-- INFORMATIONS DU FILM --}}
            <div class="sm:w-2/3 flex flex-col gap-4">
                <h1 class="text-4xl font-bold text-pink-400">{{ $film->titre }}</h1>

                <p class="text-gray-400">
                    Sorti le {{ $film->date_sortie->format('d/m/Y') }}
                </p>

                @php
                    $heures = floor($film->duree / 60);
                    $minutes = $film->duree % 60;
                @endphp

                <p class="text-gray-400">
                    Durée : {{ str_pad($heures, 2, '0', STR_PAD_LEFT) }}h {{ str_pad($minutes, 2, '0', STR_PAD_LEFT) }}
                </p>

                <p class="text-gray-300 leading-relaxed">
                    {{ $film->synopsis }}
                </p>

                {{-- SECTION GENRES AJOUTÉE --}}
                <div class="flex flex-wrap gap-2 items-center mt-2">
                    <span class="text-gray-400 font-semibold">Genres :</span>
                    @forelse($film->genres as $genre)
                        <span class="bg-pink-900/50 text-pink-300 px-3 py-1 rounded-full text-xs border border-pink-700">
                            {{ $genre->name }}
                        </span>
                    @empty
                        <span class="text-gray-500 italic text-sm">Aucun genre associé</span>
                    @endforelse
                </div>

                <div class="text-pink-300 font-semibold mt-2">
                    Note : {{ $film->note }}/5
                </div>
            </div>
        </div>

        {{-- ACTIONS --}}
        <div class="flex align-middle justify-center gap-4 p-6">
            <a href="{{ route('film.index') }}" class="bg-gray-900 block border-2 py-2 px-6 rounded-full border-gray-500 hover:border-gray-600 text-pink-300">
                Retour à la liste
            </a>

            @can('delete', $film)
                <form action="{{ route('film.destroy', $film->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce film ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-gray-900 border-2 py-2 px-6 rounded-full border-gray-500 hover:border-gray-600 text-pink-300">
                        Supprimer
                    </button>
                </form>
            @endcan

            @can('update', $film)
                <a href="{{ route('film.edit', $film->id) }}" class="bg-gray-900 border-2 py-2 px-6 rounded-full border-gray-500 hover:border-gray-600 text-pink-300">
                    Modifier
                </a>
            @endcan
        </div>

        {{-- AUTRES MÉDIAS --}}
        @if($film->medias->count() > 1)
            <div class="mt-10">
                <h2 class="text-2xl font-bold text-pink-400 mb-4">Autres médias associés</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    @foreach($film->medias->skip(1) as $media)
                        <div class="bg-gray-700 p-4 rounded-lg shadow-md">
                            <p class="text-gray-300 font-semibold">{{ ucfirst($media->type) }}</p>
                            @if(Str::contains($media->type, 'image'))
                                <img src="{{ asset($media->url) }}" alt="{{ $media->description }}" class="w-full h-auto object-cover rounded-md mt-2">
                            @endif
                            @if(Str::contains($media->type, 'video'))
                                <video controls class="w-full mt-2 rounded-md">
                                    <source src="{{ asset($media->url) }}" type="{{ $media->type }}">
                                </video>
                            @endif
                            @if(Str::contains($media->type, 'pdf'))
                                <a href="{{ asset($media->url) }}" target="_blank" class="block bg-gray-900 text-white mt-2 p-4 rounded-md text-center">
                                    📄 Voir le document PDF
                                </a>
                            @endif
                            @if($media->description)
                                <p class="text-gray-400 mt-2 text-sm">{{ $media->description }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <h3 class="text-2xl font-bold text-pink-400 mb-4 text-center">Acteurs du film</h3>
        @can('update', $film)
        <x-films.add-actor
            :tache="$film"
            :action="route('acteur.add', ['id' => $film->id])"
            method="delete"
            title="Ajouter un acteur au film">
            <i class="fa-solid fa-plus"></i> Ajouter un acteur
        </x-films.add-actor>
        @endcan
            <section class="grid  grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($film->acteurs as $acteur)
                <x-acteur :acteur="$acteur" :film="$film"/>
            @endforeach
        </section>

        {{-- FORMULAIRE DE COMMENTAIRE --}}
        @auth
            <div class="mt-10">
                <h2 class="text-2xl font-bold text-pink-400 mb-4">Ajouter un commentaire</h2>
                <form action="{{ route('commentaire.store', $film->id) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="titre_com" class="block text-gray-300">Titre</label>
                        <input type="text" name="titre" id="titre_com" class="w-full p-2 rounded-md bg-gray-800 border border-gray-600 text-white" value="{{ old('titre') }}">
                    </div>
                    <div>
                        <label for="contenu" class="block text-gray-300">Contenu</label>
                        <textarea name="contenu" id="contenu" rows="4" class="w-full p-2 rounded-md bg-gray-800 border border-gray-600 text-white">{{ old('contenu') }}</textarea>
                    </div>
                    <div>
                        <label for="note_com" class="block text-gray-300">Note (sur 5)</label>
                        <input type="number" name="note" id="note_com" min="0" max="5" step="0.5" class="w-24 p-2 rounded-md bg-gray-800 border border-gray-600 text-white" value="{{ old('note') }}">
                    </div>
                    <button type="submit" class="bg-pink-500 hover:bg-pink-600 text-white font-semibold py-2 px-6 rounded-full">
                        Publier
                    </button>
                </form>
            </div>
        @endauth

        {{-- LISTE DES COMMENTAIRES --}}
        <h2 class="pt-10 text-2xl font-bold text-pink-400 mb-4">Commentaires</h2>
        @php
            $commentairesValides = $film->commentaires->where('statut', 'validé');
        @endphp

        @if($commentairesValides->isNotEmpty())
            <div class="space-y-4">
                @foreach($commentairesValides as $comment)
                    <x-comment
                        :user-name="$comment->user->name ?? 'Anonyme'"
                        :title="$comment->titre"
                        :content="$comment->contenu"
                        :note="$comment->note"
                        :created-at="$comment->created_at"
                    />
                @endforeach
            </div>
        @else
            <p class="text-gray-400 italic">Ce film ne contient aucun commentaire validé.</p>
        @endif
    </section>
</x-layout.app>
