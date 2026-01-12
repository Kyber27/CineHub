<x-layout.app>
    <div class="container mx-auto m-10">
        <h1 class="text-3xl font-bold text-pink-500 mb-6">Gestion des commentaires</h1>

        @if($commentaires->isNotEmpty())
            <div class="space-y-6">
                @foreach($commentaires as $comment)
                    <div class="bg-gray-800 p-4 rounded-lg shadow-md">
                        <x-comment
                            :user-name="$comment->user->name ?? 'Anonyme'"
                            :title="$comment->titre"
                            :content="$comment->contenu"
                            :note="$comment->note"
                            :created-at="$comment->created_at"
                        />

                        <div class="flex gap-4 mt-4">
                            <form action="{{ route('commentaire.valider', $comment->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded">
                                    Valider
                                </button>
                            </form>

                            <form action="{{ route('commentaire.destroy', $comment->id) }}" method="POST"
                                  onsubmit="return confirm('Supprimer ce commentaire ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-400">Aucun commentaire en attente de validation.</p>
        @endif
    </div>
</x-layout.app>
