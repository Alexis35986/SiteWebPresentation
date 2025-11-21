<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    @vite('resources/css/app.css')

    <style>
    [x-cloak] { 
        display: none !important; 
    }
</style>
</head>

<body class="bg-[#0f0f11] text-white font-sans">

<!-- Navigation sombre premium -->
<nav class="w-full bg-[#151518]/80 backdrop-blur-xl border-b border-white/5 shadow-[0_4px_20px_rgba(0,0,0,0.4)] z-40">

    <!-- Halo lumineux subtil -->
    <div class="absolute inset-0 bg-gradient-to-r from-[#ff7a1a]/10 via-transparent to-indigo-500/10 pointer-events-none"></div>

    <div class="relative container mx-auto flex justify-between items-center px-6 py-5">

        <!-- Logo -->
        <a href="/" class="flex items-center space-x-3">
            <img src="{{ asset('images/logo.png') }}" alt="Logo WebCrea"
                 class="h-12 w-auto object-contain rounded-lg shadow-md shadow-black/40">
            <span class="text-2xl font-semibold tracking-wide">WebCrea</span>
        </a>

        @if(session('user') && session('user')->role === 'super')
            <a href="{{ route('admin.index') }}" class="hidden md:block hover:text-[#ff7a1a] transition">Admin</a>
            <a href="{{ route('statistiques') }}" class="hidden md:inline-block hover:text-[#ff7a1a] transition">Statistiques</a>
            @endif

        <!-- Menu Desktop -->
        <ul class="hidden md:flex space-x-8 text-lg font-medium items-center">

            <li>
                <a href="/" class="hover:text-[#ff7a1a] transition">Accueil</a>
            </li>

            <li>
                <a href="/about" class="hover:text-[#ff7a1a] transition">À propos</a>
            </li>

            <li>
                <a href="/contact" class="hover:text-[#ff7a1a] transition">Contact</a>
            </li>

            @if(session('user'))
                <li>
                    <a href="{{ route('rdv.vos') }}" class="font-semibold hover:text-indigo-300 transition">
                        Vos rendez-vous
                    </a>
                </li>

                <li>
                    <a href="{{ route('espace.user') }}" class="hover:text-[#ff7a1a] transition">
                        Mes informations
                    </a>
                </li>

                <li>
                    <a href="{{ route('users.logout') }}"
                       onclick="return confirm('Êtes-vous sûr de vouloir vous déconnecter ?');"
                       class="px-4 py-2 rounded-xl bg-[#ff7a1a] text-white font-semibold 
                              shadow-lg shadow-black/40 hover:bg-[#e56a0f] hover:scale-105 
                              transition transform">
                        Déconnexion
                    </a>
                </li>
            @else
                <li>
                    <a href="/connect"
                       class="px-4 py-2 rounded-xl bg-white/10 text-white border border-white/20 
                              hover:bg-white/20 transition backdrop-blur">
                        Se connecter
                    </a>
                </li>

                <li>
                    <a href="/inscription"
                       class="px-4 py-2 rounded-xl bg-[#ff7a1a] text-white font-semibold 
                              shadow-lg hover:bg-[#e56a0f] hover:scale-105 transition">
                        S'inscrire
                    </a>
                </li>
            @endif
        </ul>

        <!-- Bouton menu mobile -->
        <div class="md:hidden">
            <button id="mobile-menu-button" class="focus:outline-none">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </div>

    <!-- Overlay mobile -->
    <div id="mobile-menu-overlay" class="hidden fixed inset-0 bg-black/50 z-30"></div>

    <!-- Menu mobile -->
    <div id="mobile-menu"
         class="hidden md:hidden fixed top-0 right-0 w-3/4 max-w-sm h-full bg-[#151518]/95 
                backdrop-blur-xl border-l border-white/10 z-40 shadow-lg">

        <ul class="flex flex-col px-6 py-6 space-y-6 text-white font-medium">

            <li><a href="/" class="hover:text-[#ff7a1a] transition">Accueil</a></li>
            <li><a href="/about" class="hover:text-[#ff7a1a] transition">À propos</a></li>
            <li><a href="/contact" class="hover:text-[#ff7a1a] transition">Contact</a></li>

            @if(session('user'))
                <li><a href="{{ route('rdv.vos') }}" class="font-semibold hover:text-indigo-300 transition">Vos rendez-vous</a></li>
                <li><a href="{{ route('espace.user') }}" class="hover:text-[#ff7a1a] transition">Mes informations</a></li>
                <li><a href="{{ route('users.logout') }}" class="hover:text-red-300 transition">Déconnexion</a></li>
            @else
                <li><a href="/connect" class="hover:text-[#ff7a1a] transition">Se connecter</a></li>
                <li><a href="/inscription" class="hover:text-[#ff7a1a] transition">S'inscrire</a></li>
            @endif
        </ul>
    </div>
</nav>

<!-- Contenu -->
<main class="p-6">
    @yield('content')
</main>

<script>
    const btn = document.getElementById('mobile-menu-button');
    const menu = document.getElementById('mobile-menu');
    const overlay = document.getElementById('mobile-menu-overlay');

    btn.addEventListener('click', () => {
        menu.classList.toggle('hidden');
        overlay.classList.toggle('hidden');
    });

    overlay.addEventListener('click', () => {
        menu.classList.add('hidden');
        overlay.classList.add('hidden');
    });
</script>

</body>
</html>
