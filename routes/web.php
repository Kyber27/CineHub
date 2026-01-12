<?php

use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\ActeurController;
use App\Http\Controllers\Auth\ProfilController;
use App\Http\Controllers\Comment\CommentaireAdminController;
use App\Http\Controllers\CommentaireController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\ParticipeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('accueil');
})->name('accueil');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
    ->middleware(['guest'])
    ->name('password.request');
Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
    ->middleware(['guest'])
    ->name('password.email');
Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])
    ->middleware(['guest'])
    ->name('password.reset');
Route::post('/reset-password', [NewPasswordController::class, 'store'])
    ->middleware(['guest'])
    ->name('password.store');


// Routes publiques (utilisateurs anonymes)

Route::get('/films', [FilmController::class, 'index'])
    ->name('film.index');

// Routes pour les gestionnaires et administrateurs

Route::middleware(['auth', 'role:gestionnaire,admin'])->group(function () {
    Route::get('/films/create', [FilmController::class, 'create'])->name('film.create');
    Route::post('/films', [FilmController::class, 'store'])->name('film.store');

    Route::get('/films/{film}/edit', [FilmController::class, 'edit'])->name('film.edit');
    Route::put('/films/{film}', [FilmController::class, 'update'])->name('film.update');

    Route::delete('/films/{film}', [FilmController::class, 'destroy'])->name('film.destroy');

    Route::post('/participants/add/{id}', [ParticipeController::class, 'addParticipant'])->name('acteur.add');
    Route::post('/participants{tache_id}/update/{personne_id}', [ParticipeController::class, 'updateParticipant'])->name('acteur.update');
    Route::delete("/participants/{tache_id}/remove/{personne_id}", [ParticipeController::class, 'removeParticipant'])->name('acteur.remove');
});


// Routes pour les utilisateurs authentifiés (rôle user, gestionnaire, admin)

Route::middleware(['auth', 'role:user,gestionnaire,admin'])->group(function () {

    // Profil
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::patch('/profil', [ProfilController::class, 'updateProfil'])->name('profil.update');
    Route::patch('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password.update');
    Route::delete('/profil', [ProfilController::class, 'destroy'])->name('profil.destroy');

    // Commentaires utilisateur
    Route::post('/films/{film}/commentaires', [CommentaireController::class, 'store'])
        ->name('commentaire.store'); // Ajouter un commentaire

    Route::get('/commentaires/{commentaire}/edit', [CommentaireController::class, 'edit'])
        ->name('commentaire.edit'); // Formulaire de modification

    Route::put('/commentaires/{commentaire}', [CommentaireController::class, 'update'])
        ->name('commentaire.update'); // Sauvegarder la modification

    Route::delete('/commentaires/{commentaire}/user', [CommentaireController::class, 'destroyUser'])
        ->name('commentaire.destroyUser'); // Suppression par l'utilisateur

    Route::get('/mes-commentaires', function () {
        $commentaires = auth()->user()->commentaires()->with('film')->get();
        return view('comment.commentaireUser', compact('commentaires'));
    })->name('commentaire.user');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/commentaires', [CommentaireAdminController::class, 'index'])
        ->name('admin.commentaires'); // Liste des commentaires en attente

    Route::patch('/commentaires/{commentaire}/valider', [CommentaireAdminController::class, 'valider'])
        ->name('commentaire.valider'); // Validation par l'admin

    Route::delete('/commentaires/{commentaire}', [CommentaireAdminController::class, 'destroy'])
        ->name('commentaire.destroy'); // Suppression par l'admin
    Route::get('/films/{film}', [FilmController::class, 'show'])
        ->name('film.show');
    Route::get('/acteurs/{acteur}', [ActeurController::class, 'show'])
        ->name('acteur.show');
});
