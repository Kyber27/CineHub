<?php

namespace App\View\Components\Films;

use App\Models\Acteur;
use App\Models\Film;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AddActor extends Component {
    public Film $film;
    public string $action;
    public ?string $message;
    public string $title;

    /**
     * Create a new component instance.
     */
    public function __construct(Film $film, string $action, string $title = "Media", ?string $message = null) {
        $this->film = $film;
        $this->action = $action;
        $this->message = $message;
        $this->title = $title;
    }

    public function Acteurs() {
        return Acteur::all();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string {
        return view('components.films.add-actor');
    }
}
