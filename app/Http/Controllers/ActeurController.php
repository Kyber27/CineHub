<?php

namespace App\Http\Controllers;

use App\Models\Acteur;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Session;

class ActeurController extends Controller
{
    public function show($id): View {
        $success = Session::get('success');
        $acteur = Acteur::findOrFail($id);
        return view('acteurs.show', compact('acteur'), ['success' => $success]);
    }
}
