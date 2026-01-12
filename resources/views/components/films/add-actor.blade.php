<div x-data="{ open: false }" class="inline-block">
    <!-- Bouton d'ouverture -->
    <button type="button" @click="open = true"
        {{ $attributes->merge(['class' => 'bg-gray-900 border-2 py-2 px-6 rounded-full border-gray-500 text-pink-300 font-semibold
                                       hover:border-gray-600 hover:text-pink-400 transition']) }}>
        {{ $slot}}
    </button>

    <!-- Modal -->
    <div x-show="open" class=" fixed inset-0 flex items-center justify-center z-50">
        <div @click.away="open = false"
             class="bg-gray-800 p-6 rounded-xl shadow-md w-128">

            <h2 class="text-lg font-bold mb-4">{{ $title ?? 'Confirmer l’action' }}</h2>
            <p class="mb-4">{{ $message ?? 'Procédez à l\'action' }}</p>

            <div class="flex justify-center gap-2">

                <!-- Formulaire -->
                <form action="{{ $action }}" method="POST" class="w-full">
                    @method('POST')
                    @csrf

                    <h3>Formulaire pour ajouter une personne</h3>
                    <div class="mb-4 mt-4" p-4 border-b>
                        <label for="personne_id" class="block text-sm font-medium text-gray-700 dark:text-white">Sélectionner
                            une personne</label>
                        <select id="personne_id" name="personne_id" required
                                class="mt-1 block w-full rounded-md text-2xl font-semibold border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            <option value="" disabled selected>-- Choisir une personne --</option>
                            @foreach($Acteurs() as $acteur)
                                <option
                                    value="{{ $acteur->id }}">{{ $acteur->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700 dark:text-white">Rôle</label>
                        <input type="text" name="role" id="role" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                               placeholder="Role">
                    </div>
                    <div>
                        <label for="Quotite" class="block text-sm font-medium text-gray-700 dark:text-white mt-4">Note</label>
                        <input type="number" name="note" id="note" min="0" max="5" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                               placeholder="0">
                    </div>
                    <div class="flex justify-end gap-2 mt-4 pt-6 border-t">
                        <button type="button" @click="open = false"
                                class="bg-gray-900 border-2 py-2 px-6 rounded-full border-gray-500 text-pink-300 font-semibold
                                       hover:border-gray-600 hover:text-pink-400 transition">
                            Annuler
                        </button>
                        <button type="submit"
                                class='bg-gray-900 border-2 py-2 px-6 rounded-full border-gray-500 text-pink-300 font-semibold
                                       hover:border-gray-600 hover:text-pink-400 transition'>
                            Ajouter
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
