<?php

namespace App\Http\Controllers;

use App\Models\Commentaire;
use App\Models\Film;
use Illuminate\Http\Request;

class CommentaireController extends Controller
{
    public function store(Request $request, Film $film)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'contenu' => 'required|string',
            'note' => 'required|numeric|min:0|max:5',
        ], [
            'titre.required' => 'Le titre est obligatoire',
            'contenu.required' => 'Le contenu est obligatoire',
            'note.required' => 'La note est obligatoire',
        ]);

        $film->commentaires()->create([
            'titre' => $validated['titre'],
            'contenu' => $validated['contenu'],
            'note' => $validated['note'],
            'statut' => 'en_attente',
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('film.show', $film->id)
            ->with('success', 'Commentaire ajouté et en attente de validation.');
    }

    public function edit(Commentaire $commentaire)
    {
        $this->authorize('update', $commentaire); // Policy pour vérifier que l'utilisateur est bien le propriétaire
        return view('commentaires.edit', compact('commentaire'));
    }

    public function update(Request $request, Commentaire $commentaire)
    {
        $this->authorize('update', $commentaire);

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'contenu' => 'required|string',
            'note' => 'required|numeric|min:0|max:5',
        ]);

        $commentaire->update($validated);

        return redirect()->route('profil.show')->with('success', 'Commentaire modifié avec succès.');
    }

    public function destroyUser(Commentaire $commentaire)
    {
        $this->authorize('delete', $commentaire);

        $commentaire->delete();

        return redirect()->route('profil.show')->with('success', 'Commentaire supprimé définitivement.');
    }
}
