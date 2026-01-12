<div class="bg-gray-700 p-4 mt-5 rounded-lg shadow-md">
    <p class="text-gray-300 font-semibold">
        {{ $userName ?? 'Anonyme' }}
    </p>

    @if(!empty($title))
        <p class="text-pink-300 font-bold mt-1">
            {{ $title }}
        </p>
    @endif

    <p class="text-gray-400 mt-2">
        {{ $content }}
    </p>

    @if(!empty($note))
        <p class="text-yellow-400 font-semibold mt-2">
            Note : {{ $note }}/5
        </p>
    @endif

    <p class="text-gray-500 text-sm mt-1">
        Publié le {{ \Carbon\Carbon::parse($createdAt)->format('d/m/Y H:i') }}
    </p>
</div>
