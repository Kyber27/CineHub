<?php

namespace App\Http\Controllers\Comment;

use App\Http\Controllers\Controller;
use App\Models\Commentaire;

class CommentaireAdminController extends Controller
{
    public function index()
    {
        $commentaires = Commentaire::where('statut', 'en_attente')->get();

        return view('comment.commentaireAdmin', compact('commentaires'));
    }
    public function valider(Commentaire $commentaire)
    {
        $commentaire->update(['statut' => 'validé']);

        return back()->with('success', 'Commentaire validé avec succès.');
    }

    public function destroy(Commentaire $commentaire)
    {
        $commentaire->delete();

        return back()->with('success', 'Commentaire supprimé avec succès.');
    }
}
