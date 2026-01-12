<?php

namespace App\View\Components\Films;

use App\Models\Acteur;
use App\Models\Film;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
use Illuminate\View\Component;

class UpdateFilmActor extends Component {
    public Film $film;
    public string $action;
    public ?string $message;
    public string $title;
    public Acteur $acteur;

    /**
     * Create a new component instance.
     */
    public function __construct(Film $film, Acteur $acteur, string $action, string $title = "Media", ?string $message = null) {
        $this->film = $film;
        $this->acteur = $acteur;
        $this->action = $action;
        $this->message = $message;
        $this->title = $title;
    }


    public function role(): ?string {
        Log::info("Recherche du rôle pour l'acteur ID {$this->acteur->id} dans le film ID {$this->film->id}");
        $participant = $this->film->acteurs()->where('acteur_id', $this->acteur->id)->first();
        if (!$participant) {
            return "N.C.";
        }
        return $participant?->pivot->role;
    }

    public function note(): float {
        $participant = $this->film->acteurs()->where('acteur_id', $this->acteur->id)->first();
        if (!$participant) {
            return "N.C.";
        }
        return $participant?->pivot->note;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string {
        return view('components.films.update-film-actor');
    }
}
