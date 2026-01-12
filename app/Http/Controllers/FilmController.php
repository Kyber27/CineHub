<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Media;
use App\Policies\FilmPolicy;
use Illuminate\Support\Facades\Gate;
use \Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use \Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

#[UsePolicy(FilmPolicy::class)]
class FilmController extends Controller
{
    public function index(): View {
        $this->authorize('viewAny', Film::class);
        $titre = request()->input('titre', null);
        $titreCookie = request()->cookie('titre', null);
        $duree = request()->input('duree', null);
        $dureeCookie = request()->cookie('duree', null);
        $note = request()->input('note', null);
        $noteCookie = request()->cookie('note', null);
        $query = Film::query();
        // déterminer le titre
        if (!isset($titre) && !isset($titreCookie)) {
            $titre = 'All';
        } else if (!isset($titre)) {
            $titre= $titreCookie;
        }
        if (!isset($duree) && !isset($dureeCookie)) {
            $duree = '2000';
        }  else if (!isset($duree)) {
            $duree = $dureeCookie;
        }
        if (!isset($note) && !isset($noteCookie)) {
            $note = '5';
        }  else if (!isset($note)) {
            $note = $noteCookie;
        }
        // mettre à jour le cookie
        Cookie::queue('titre', $titre, 10);
        Cookie::queue('duree', $titreCookie, 10);
        Cookie::queue('note', $note, 10);
        if ($titre != 'All') {
            $query->where('titre', "LIKE", "%" . $titre . "%");
            if ($duree != '') {
                $query->where('duree', "<", $duree);
            }
            if ($note != '') {
                $query->where('note', ">", $note);
            }
        }

        $query->orderBy('titre');
        $films = $query->get();
        return view('films.index', ['films' => $films]);
    }

    public function show($id): View {
        $success = Session::get('success');
        $film = Film::with(['comments' => function ($query) {
            $query->where('is_validated', true);
        }])->findOrFail($id);

        Gate::authorize('view', $film);

        return view('films.show', compact('film'), ['success' => $success]);
    }

    public function create(): View {
        Gate::authorize('create', Film::class);
        return view('films.create');
    }

    public function store(Request $request): RedirectResponse {
        Gate::authorize('create', Film::class);

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'date_sortie' => 'required|date',
            'synopsis' => 'required|string|max:255',
            'duree' => 'required|numeric',
            'note' => 'required|numeric|decimal:0,2|min:0|max:5',
            'media_file' => 'required|max:20480',
        ], [
            'titre' => 'Le titre est nécessaire pour enregistrer un film',
            'date_sortie' => 'La date de sortie doit est obligatoire',
            'synopsis' => 'Le synopsis est obligatoire',
            'duree' => 'Le duree est obligatoire',
            'note' => 'La note doit être comprise entre 0 et 5',
            'media' => 'L\'image doit être valide',
        ])->validate();

        $film = Film::create($validated);

        // ----- Upload média -----
        $file = $request->file('media_file');
        $path = $file->store('medias', 'public');

        Media::create([
            'film_id' => $film->id,
            'type' => 'image',
            'url' => 'storage/' . $path,
            'description' => 'Affiche du film'
        ]);
        // Création du film
        $film = new Film();
        $film->titre = $request->input('titre');
        $film->date_sortie = $request->input('date_sortie');
        $film->synopsis = $request->input('synopsis');
        $film->duree = $request->input('duree');
        $film->note = $request->input('note');
        $film->media = $request->input('media');
        $film->save();

        // Redirection avec un message de succès
        return redirect()->route('film.show', $film->id)->with('success', 'Film créé avec succès.');
    }

    public function edit($id): View {
        $film = Film::findOrFail($id);
        $genres = \App\Models\Genre::all();
        gate::authorize('update', $film);
        return view('films.edit', compact('film', 'genres'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $film = Film::findOrFail($id);
        Gate::authorize('update', $film);

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'date_sortie' =>  'required|date',
            'duree' => 'required|int|min:1',
            'synopsis' => 'required|string|max:1024',
            'note' => 'required|decimal:0,2|min:0|max:5',
            'media_file' => 'nullable|max:20480'
        ]);

        $film->update($validated);
        $film->genres()->sync($request->input('genres', []));

        // --- Nouveau média fourni ?
        if ($request->hasFile('media_file')) {

            // Supprimer ancien média
            if ($film->medias->isNotEmpty()) {
                $old = str_replace("storage/", "", $film->medias->first()->url);
                Storage::disk('public')->delete($old);
                $film->medias()->delete();
            }

            // Nouveau fichier
            $path = $request->file('media_file')->store('medias', 'public');

            Media::create([
                'film_id' => $film->id,
                'type' => 'image',
                'url' => 'storage/' . $path,
                'description' => 'Affiche mise à jour'
            ]);
        }

        return redirect()->route('film.show',$id)
            ->with('success', 'Film mis à jour avec succès.');

        $film = Film::findOrFail($id);
        Gate::authorize('update', $film);

        // Mise à jour des infos du film
        $film->titre = $request->input('titre');
        $film->date_sortie = $request->input('date_sortie');
        $film->duree = $request->input('duree');
        $film->synopsis = $request->input('synopsis');
        $film->note = $request->input('note');
        $film->save();

        if ($request->filled('media')) {
            // soit tu ajoutes un nouveau média
            $film->medias()->create([
                'type' => 'image',
                'url'  => $request->input('media'),
                'description' => 'Affiche du film'
            ]);
        }

        return redirect()->route('film.show', $id)->with('success', 'Film mis à jour avec succès.');
    }

    public function destroy($id): RedirectResponse {
        $film = Film::findOrFail($id);
        Gate::authorize('delete', $film);
        $film->delete();
        return redirect()->route('film.index')->with('success', 'Film supprimé avec succès.');
    }
}
