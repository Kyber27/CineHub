<div class="max-w-6xl w-full mx-auto flex items-center justify-between px-6 py-4">
    <a href="/" class="text-pink-400 text-3xl font-extrabold hover:text-pink-500 transition duration-200">
        CineHub
    </a>

    <nav class="hidden md:flex space-x-6 text-gray-300 font-medium">
        <a href="{{route("accueil")}}" class="hover:text-pink-400 transition">Accueil</a>
        <a href="{{route("film.index")}}" class="hover:text-pink-400 transition">Films</a>
        <a href="{{route("contact")}}" class="hover:text-pink-400 transition">Contact</a>
        <a href="{{route("about")}}" class="hover:text-pink-400 transition">À propos</a>
        @auth
            {{-- Lien pour l’admin : voir les commentaires en attente --}}
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.commentaires') }}"
                   class="hover:text-pink-400 transition">
                    Commentaires en attente
                </a>
            @endif

            {{-- Lien pour tous les utilisateurs connectés : voir leurs propres commentaires --}}
            <a href="{{ route('commentaire.user') }}"
               class="hover:text-pink-400 transition">
                Mes commentaires
            </a>
        @endauth
    </nav>
    @guest()
        <nav class="flex items-right gap-1">
            <a href="{{route('register')}}" class="px-3 py-2 rounded-md hover:bg-gray-700 "><i class="fas fa-user-plus"></i>
                Enregistrement</a>
            <a href="{{route('login')}}" class="px-3 py-2 rounded-md hover:bg-gray-700"><i class="fas fa-right-to-bracket"></i>
                Connexion</a>
        </nav>
    @endguest
    @auth()
        <div class="relative my-auto" x-data="{ open: false }">
            <button @click="open = !open" class="flex items-center gap-2 focus:outline-none">
                <i class="fas fa-user"></i>
                <span>{{ Auth::user()->name }} </span>
                <i class="fa-solid fa-caret-down"></i>
            </button>
            <div x-show="open" @click.away="open = false"
                 class="absolute right-0 mt-2 w-48 bg-gray-800 border border-gray-600 rounded-md shadow-lg z-10">
                <a href="{{route('profil.show')}}" class="block px-4 py-2 hover:bg-gray-700">Profil</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-700"><i
                            class="fas fa-right-from-bracket"></i> Déconnexion
                    </button>
                </form>
            </div>
        </div>
    @endauth

</div>
