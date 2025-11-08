<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gradient-to-b from-white to-gray-100 font-sans">

<!-- Navigation -->
<nav class="bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-xl sticky top-0 z-50">
    <div class="container mx-auto flex justify-between items-center px-6 py-4">
        <!-- Logo et nom -->
        <a href="/" class="flex items-center space-x-3">
            <img src="{{ asset('images/logo.png') }}" alt="Logo WebCrea" class="h-12 w-auto object-contain rounded-lg">
            <span class="text-2xl font-bold tracking-wide drop-shadow-lg">WebCrea</span>
        </a>

        @if(session('user') && session('user')->role === 'super')
            <a href="{{ route('admin.index') }}" class="px-4 py-2 hover:text-indigo-600">Admin</a>
        @endif

        <!-- Menu principal desktop -->
        <ul class="hidden md:flex space-x-6 text-lg font-medium items-center">
            <li>
                <a href="/" class="hover-link relative group">
                    Accueil
                    <span class="block h-0.5 w-0 bg-white transition-all duration-300 group-hover:w-full"></span>
                </a>
            </li>
            <li>
                <a href="/about" class="hover-link relative group">
                    À propos
                    <span class="block h-0.5 w-0 bg-white transition-all duration-300 group-hover:w-full"></span>
                </a>
            </li>
            <li>
                <a href="/contact" class="hover-link relative group">
                    Contact
                    <span class="block h-0.5 w-0 bg-white transition-all duration-300 group-hover:w-full"></span>
                </a>
            </li>

            @if(session('user'))
                <li>
                    <a href="{{ route('rdv.vos') }}" 
                       class="hover-link relative group text-green-100 font-semibold">
                        Vos rendez-vous
                        <span class="block h-0.5 w-0 bg-green-100 transition-all duration-300 group-hover:w-full"></span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('espace.user') }}" class="hover-link relative group">
                        Mes informations
                        <span class="block h-0.5 w-0 bg-white transition-all duration-300 group-hover:w-full"></span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('users.logout') }}"
                       onclick="return confirm('Êtes-vous sûr de vouloir vous déconnecter ?');"
                       class="px-4 py-2 rounded-full bg-white text-blue-600 font-semibold shadow hover:bg-blue-50 hover:scale-105 transition transform">
                        Déconnexion
                    </a>
                </li>
            @else
                <li>
                    <a href="/connect"
                       class="px-4 py-2 rounded-full bg-white text-blue-600 font-semibold shadow hover:bg-blue-50 hover:scale-105 transition transform flex items-center space-x-2">
                        <span>Se connecter</span>
                    </a>
                </li>
                <li>
                    <a href="/inscription"
                       class="px-4 py-2 rounded-full bg-blue-600 text-white font-semibold shadow hover:bg-blue-700 hover:scale-105 transition transform flex items-center space-x-2">
                        <span>S'inscrire</span>
                    </a>
                </li>
            @endif
        </ul>

        <!-- Menu mobile toggle -->
        <div class="md:hidden">
            <button id="mobile-menu-button" class="focus:outline-none">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </div>

    <!-- Overlay mobile -->
    <div id="mobile-menu-overlay" class="hidden fixed inset-0 bg-black/50 z-40"></div>

    <!-- Menu mobile -->
    <div id="mobile-menu" class="hidden md:hidden fixed top-0 right-0 w-3/4 max-w-sm h-full bg-blue-600 z-50 shadow-lg">
        <ul class="flex flex-col px-6 py-6 space-y-4 text-white font-medium">
            <li><a href="/" class="hover:text-gray-200 transition">Accueil</a></li>
            <li><a href="/about" class="hover:text-gray-200 transition">À propos</a></li>
            <li><a href="/contact" class="hover:text-gray-200 transition">Contact</a></li>

            @if(session('user'))
                <li><a href="{{ route('rdv.vos') }}" class="hover:text-gray-200 transition font-semibold">Vos rendez-vous</a></li>
                <li><a href="{{ route('espace.user') }}" class="hover:text-gray-200 transition">Mes informations</a></li>
                <li><a href="{{ route('users.logout') }}" class="hover:text-gray-200 transition">Déconnexion</a></li>
            @else
                <li><a href="/connect" class="hover:text-gray-200 transition">Se connecter</a></li>
                <li><a href="/inscription" class="hover:text-gray-200 transition">S'inscrire</a></li>
            @endif
        </ul>
    </div>
</nav>

<!-- Contenu principal -->
<main class="p-6">
    @yield('content')
</main>

<!-- Script pour menu mobile -->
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
