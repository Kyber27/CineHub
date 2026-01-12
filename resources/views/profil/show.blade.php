{{-- resources/views/profil/show.blade.php --}}
<x-layout.app>
    <section class="profil-page text-white mx-auto max-w-4xl mt-10 px-6 mb-5">

        <div class="bg-gray-800 border border-gray-700 rounded-lg p-6 shadow-lg mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div
                        class="w-16 h-16 bg-pink-500 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div>
                        <h1 class="text-3xl font-extrabold text-pink-400">{{ $user->name }}</h1>
                        <p class="text-gray-300">{{ $user->email }}</p>
                        @if($user->email_verified_at)
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-700 text-white">
                                Email vérifié
                            </span>
                        @else
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-700 text-white">
                                Email non vérifié
                            </span>
                        @endif
                    </div>
                </div>
                <a href="{{ route('profil.edit') }}"
                   class="bg-pink-500 hover:bg-pink-600 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">
                    <i class="fa-solid fa-user-pen"></i> Modifier
                </a>
            </div>
        </div>

        <div class="bg-gray-800 border border-gray-700 rounded-lg p-6 shadow-lg mb-6">
            <h2 class="text-2xl mb-4 text-pink-300 font-semibold">Mes informations</h2>

            <div class="space-y-4 text-gray-300">
                <div>
                    <label class="block text-sm font-medium text-gray-200">Nom complet : </label>
                    <p class="mt-1">{{ $user->name }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-200">Adresse mail : </label>
                    <p class="mt-1">{{ $user->email }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-200">Membre depuis le : </label>
                    <p class="mt-1">{{ $user->created_at->format('d/m/Y') }}</p>
                </div>
            </div>
        </div>



        {{-- supprimer le compte --}}
        <div class="bg-gray-800 border border-gray-700 rounded-lg p-6 shadow-lg text-white">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h3 class="font-medium">Supprimer définitivement mon compte</h3>
                    <p class="text-sm text-gray-300">
                        Attention : cette action est irréversible. Toutes vos données seront effacées.
                    </p>
                </div>

                <button onclick="confirmAccountDeletion()"
                        class="bg-red-700 hover:bg-red-800 text-white font-bold py-2 px-4 rounded-lg transition duration-200">
                    Supprimer
                </button>
            </div>

        </div>


    <div id="deleteAccountModal"
         class="fixed inset-0 bg-gray-900 bg-opacity-70 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border border-gray-700 w-96 shadow-lg rounded-md bg-gray-800 text-white">
            <div class="mt-3 text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                    <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                </div>

                <h3 class="text-lg leading-6 font-medium text-pink-400 mt-4">
                    Confirmation
                </h3>

                <div class="mt-2 px-7 py-3">
                    <p class="text-sm text-gray-300">
                        Êtes-vous sûr de vouloir supprimer votre compte ? Cette action est irréversible.
                    </p>

                    <form id="deleteAccountForm" method="POST" action="{{ route('profil.destroy') }}" class="mt-4">
                        @csrf
                        @method('DELETE')

                        <div class="mb-4 text-left">
                            <label for="confirmPassword" class="block text-sm font-medium text-gray-200">
                                Mot de passe :
                            </label>
                            <input type="password"
                                   id="confirmPassword"
                                   name="password"
                                   required
                                   class="mt-1 block w-full px-3 py-2 bg-gray-900 border border-gray-600 rounded-md text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        </div>

                        <div class="items-center px-4 py-3">
                            <button type="submit"
                                    class="px-4 py-2 bg-red-700 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-red-800 focus:outline-none focus:ring-2 focus:ring-red-400">
                                Oui, supprimer
                            </button>

                            <button type="button"
                                    onclick="closeDeleteModal()"
                                    class="mt-3 px-4 py-2 bg-gray-700 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500">
                                Annuler
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmAccountDeletion() {
            document.getElementById('deleteAccountModal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('deleteAccountModal').classList.add('hidden');
            document.getElementById('confirmPassword').value = '';
        }

        document.getElementById('deleteAccountModal').addEventListener('click', function (e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });
    </script>
    </section>
</x-layout.app>
