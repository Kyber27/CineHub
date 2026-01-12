<x-layout.app>
    <div class="container mx-auto m-10">
        <h1 class="text-3xl font-bold text-pink-500 mb-6">Mon profil</h1>

        {{-- Infos utilisateur --}}
        <div class="bg-gray-800 p-4 rounded-lg mb-6">
            <p class="text-gray-300">Nom : {{ auth()->user()->name }}</p>
            <p class="text-gray-300">Email : {{ auth()->user()->email }}</p>
        </div>

        {{-- Section commentaires --}}
        <h2 class="text-2xl font-bold text-pink-400 mb-4">Mes commentaires</h2>

        @if(auth()->user()->commentaires->isNotEmpty())
            <div class="space-y-6">
                @foreach(auth()->user()->commentaires as $comment)
                    <div class="bg-gray-700 p-4 rounded-lg shadow-md">
                        <p class="text-gray-300 font-semibold">
                            Film : {{ $comment->film->titre }}
                        </p>

                        <p class="text-pink-300 font-bold mt-1">
                            {{ $comment->titre }}
                        </p>

                        <p class="text-gray-400 mt-2">
                            {{ $comment->contenu }}
                        </p>

                        <p class="text-yellow-400 font-semibold mt-2">
                            Note : {{ $comment->note }}/5
                        </p>

                        <p class="text-gray-500 text-sm mt-1">
                            Publié le {{ \Carbon\Carbon::parse($comment->created_at)->format('d/m/Y H:i') }}
                        </p>

                        {{-- Statut --}}
                        <p class="mt-2 text-sm
                            @if($comment->statut === 'validé') text-green-400
                            @elseif($comment->statut === 'en_attente') text-yellow-400
                            @else text-red-400 @endif">
                            Statut : {{ ucfirst($comment->statut) }}
                        </p>

                        {{-- Actions utilisateur --}}
                        @if(in_array($comment->statut, ['en_attente', 'supprimé']))
                            <div class="flex gap-4 mt-3">
                                {{-- Modifier --}}
                                <a href="{{ route('commentaire.edit', $comment->id) }}"
                                   class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-1 rounded">
                                    Modifier
                                </a>

                                {{-- Supprimer --}}
                                <form action="{{ route('commentaire.destroyUser', $comment->id) }}" method="POST"
                                      onsubmit="return confirm('Supprimer définitivement ce commentaire ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-1 rounded">
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-400">Vous n'avez soumis aucun commentaire.</p>
        @endif
    </div>
</x-layout.app>
