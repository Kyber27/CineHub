<x-layout.app>
    <div>
        @if($success)
            <div class="font-bold mt-4 p-2 w-2/3 mx-auto form-control border-2 rounded-xl border-emerald-700 bg-emerald-400">
                {{$success}}
            </div>
        @endif
    </div>

    <section class="max-w-6xl mx-auto px-6 mt-10 mb-10">

        <div class="bg-gray-800 border border-gray-700 rounded-xl p-8 shadow-lg text-white flex flex-col sm:flex-row gap-8">
            {{-- INFORMATIONS DE L'ACTEUR --}}
            <div class="sm:w-2/3 flex flex-col gap-4">
                <h1 class="text-4xl font-bold text-pink-400">{{ $acteur->name }}</h1>

                <p class="text-gray-400">
                    Né le {{ $acteur->date_naissance->format('d/m/Y') }}
                </p>

                <p class="text-gray-300 leading-relaxed">
                    {{ $acteur->biographie }}
                </p>
            </div>
        </div>

        <section class="mt-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($acteur->films as $film)
                <x-film :film="$film"/>
            @endforeach
        </section>

    </section>
</x-layout.app>
