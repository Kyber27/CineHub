@php use Carbon\Carbon; @endphp

@props(['film' => $film])

<div class="bg-gray-800 border border-gray-700 rounded-xl p-6 shadow-lg text-white w-full">
    <h3 class="text-2xl font-bold text-pink-400 mb-4 text-center">{{ $film->titre }}</h3>

    @php
        $affiche = $film->medias->firstWhere('type', 'image');
    @endphp

    @if($affiche)
        <img
            src="{{ asset($affiche->url) }}"
            alt="Affiche de {{ $film->titre }}"
            class="w-full h-48 object-cover rounded-md mb-4"
        >
    @else
        <div class="w-full h-48 bg-gray-700 flex items-center justify-center rounded-md mb-4 text-gray-400">
            Pas d'affiche disponible
        </div>
    @endif

    <p class="text-sm text-gray-400 mb-2 text-center">
        Sorti le {{ Carbon::parse($film->date_sortie)->format('d/m/Y') }}
    </p>
    <p class="text-sm text-gray-400 mb-2 text-center">
        @php
            $heures = floor($film->duree / 60);
            $minutes = $film->duree % 60;
        @endphp
        Durée : {{ str_pad($heures, 2, '0', STR_PAD_LEFT) }}h{{ str_pad($minutes, 2, '0', STR_PAD_LEFT) }}
    </p>

    <div class="flex flex-col gap-2 sm:flex-row sm:justify-between sm:items-start">
        <p class="text-gray-300 flex-1 leading-relaxed">
            {{ $film->synopsis }}
        </p>
        <div class="text-pink-300 font-semibold text-right sm:text-left">
            Note : {{ $film->note }}/5
        </div>
    </div>
    <div class="mt-4 text-center">
        <a href="{{ route('film.show', $film->id) }}"
           class="bg-gray-900 border-2 py-2 px-4 rounded-full border-gray-500 hover:border-gray-600 text-pink-300">
            Voir les détails
        </a>
    </div>
</div>
