@php use Carbon\Carbon; @endphp

<div class="flex flex-col gap-3 bg-gray-800 border border-gray-700 rounded-xl p-6 shadow-lg text-white w-full">
    <a href="{{route("acteur.show", $acteur)}}">
    <h3 class="text-2xl font-bold text-pink-400 mb-4 text-center hover:text-pink-300">{{ $acteur->name }}</h3>
    </a>
    <div class="text-gray-300">En tant que <span class="font-bold">{{$acteur->pivot->role}}</span></div>
    <div class="text-pink-300 font-semibold">Note : {{$acteur->pivot->note}}</div>
    <p class="text-sm text-gray-400 mb-2 text-center">
        Né le {{ Carbon::parse($acteur->date_naissance)->format('d/m/Y') }}
    </p>
    <div class="text-gray-300 leading-relaxed"> {{ $acteur->biographie }}</div>
    @can('update', $film)
        <x-films.update-film-actor
            :film="$film"
            :acteur="$acteur"
            :action="route('acteur.update', ['personne_id' => $acteur->id,'tache_id' => $film->id])"
            title="Modifier la participation d'une personne dans la tâche"
            class="px-4 py-1 text-sm text-blue-600  font-semibold rounded-full border border-purple-200 hover:text-white hover:bg-blue-600 hover:border-transparent focus:outline-none focus:ring-2 focus:ring-purple-600 focus:ring-offset-2">
            <i class="fa-solid fa-user-pen"></i>
        </x-films.update-film-actor>
    @endcan
</div>
