<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ParticipeController extends Controller
{
    public function addParticipant(Request $request, int $id)
    {
        $film =Film::findOrFail($id);
        Validator::make($request->all(), [
            'personne_id' => 'required|exists:acteurs,id',
            'role' => 'required|string|max:255',
            'note' => 'required|decimal:0,2|min:0|max:5',
        ], [
            '*.required' => ':attribute obligatoire',
            'personne_id.exists' => 'La personne spécifiée n\'existe pas',
            'note.numeric' => 'La note doit être un nombre',
            'note.min' => 'La note doit être au moins de :min',
            'note.max' => 'La note ne doit pas dépasser :max',
            'role.string' => 'Le rôle doit être une chaîne de caractères',
            'role.max' => 'Le rôle ne doit pas dépasser :max caractères',
        ])->validate();
        $data = $request->all();
        $film->acteurs()->attach($data['personne_id'], [
            'role' => $data['role'],
            'note' => $data['note'],
        ]);
        return redirect()->route('film.show', ['film' => $id])
            ->with('alert.type', 'success')
            ->with('alert.message', 'Le participant a été ajouté avec succès.');
    }

    public function updateParticipant(Request $request, int $film_id, int $personne_id)
    {
        $film = Film::findOrFail($film_id);
        Validator::make($request->all(), [
            'role' => 'required|string|max:255',
            'note' => 'required|decimal:0,2|min:0|max:5',
        ], [
            '*.required' => ':attribute obligatoire',
            'note.numeric' => 'La note doit être un nombre',
            'note.min' => 'La note doit être au moins de :min',
            'note.max' => 'note ne doit pas dépasser :max',
            'role.string' => 'Le rôle doit être une chaîne de caractères',
            'role.max' => 'Le rôle ne doit pas dépasser :max caractères',
        ])->validate();
        $data = $request->all();
        $film->acteurs()->updateExistingPivot($personne_id, [
            'role' => $data['role'],
            'note' => $data['note'],
        ]);
        return redirect()->route('film.show', ['film' => $film_id])
            ->with('alert.type', 'success')
            ->with('alert.message', 'Le participant a été mis à jour avec succès.');
    }

    public function removeParticipant(int $film_id, int $acteur_id)
    {
        $film = Film::findOrFail($film_id);
        $film->participants()->detach($acteur_id);
        return redirect()->route('film.show', ['film' => $film_id])
            ->with('alert.type', 'success')
            ->with('alert.message', 'Le participant a été supprimé avec succès.');
    }
}
