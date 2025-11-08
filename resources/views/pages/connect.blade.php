@extends('layouts.app')

@section('title', 'Commencez votre projet')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100 py-12 px-4 sm:px-6 lg:px-8">
    <div class="bg-white shadow-2xl rounded-3xl overflow-hidden grid grid-cols-1 md:grid-cols-2 max-w-5xl w-full">
        
        <!-- Image à gauche -->
        <div class="relative">
            <img src="{{ asset('images/imageConnect.png') }}" 
                 alt="Projet WebCrea" 
                 class="w-full h-full object-cover transition-transform duration-700 hover:scale-110">
            <div class="absolute inset-0 bg-gradient-to-r from-black/40 to-transparent"></div>
            <div class="absolute bottom-6 left-6 text-white">
                <h2 class="text-3xl font-bold drop-shadow-lg">Commencez votre projet dès aujourd'hui</h2>
                <p class="mt-2 text-lg drop-shadow">Rejoignez notre plateforme et développez vos idées avec style.</p>
            </div>
        </div>

        <!-- Formulaire à droite -->
        <div class="p-10 flex flex-col justify-center">
            <h3 class="text-2xl font-bold text-gray-800 mb-6 text-center">Se connecter</h3>

            <form action="{{ route('users.login') }}" method="POST" class="space-y-5">
                @csrf
                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                    <input type="email" id="email" name="email" placeholder="Votre email"
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm hover:shadow-md">
                </div>
                
                <!-- Mot de passe -->
                <div class="relative">
                    <label for="mdp" class="block text-sm font-semibold text-gray-700 mb-1">Mot de passe</label>
                    
                    <!-- Champ mot de passe -->
                    <input type="password" id="mdp" name="mdp" placeholder="Votre mot de passe"
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 pr-12 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm hover:shadow-md">
                    
                    <!-- Icône de l'œil centrée verticalement -->
                    <button type="button" id="togglePassword" 
                            class="absolute top-1/2 right-4 -translate-y-[1%] flex items-center justify-center">
                        <img id="eyeIcon" 
                            src="{{ asset('images/eye-slash.png') }}" 
                            alt="Afficher le mot de passe" 
                            class="w-6 h-6 opacity-70 hover:opacity-100 transition">
                    </button>
                </div>

                <!-- Message d'erreur sous le champ mot de passe -->
                @if(session('error') && session('error') == 'Trop de tentatives. Veuillez réessayer dans quelques minutes.')
                    <div class="w-full bg-red-100 border border-red-400 text-red-700 p-4 rounded-xl mb-6 text-center">
                        <strong>Attention !</strong> Vous avez dépassé le nombre de tentatives autorisées. Veuillez réessayer dans quelques minutes.
                    </div>
                @elseif(session('error')) <!-- Affiche uniquement si c'est une erreur différente de 429 -->
                    <div class="w-full bg-red-100 border border-red-400 text-red-700 p-4 rounded-xl mb-6 text-center">
                        <strong>Attention !</strong> {{ session('error') }}
                    </div>
                @endif

                <!-- Bouton -->
                <div class="pt-2 text-center mt-8 text-center">
                    <button type="submit"   
                            class="w-full bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-semibold px-6 py-3 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300">
                        Se connecter
                    </button>
                </div>
            </form>

            @if(session('success'))
                <p class="text-green-600 text-center mt-5 font-medium">{{ session('success') }}</p>
            @endif
        </div>
    </div>
</div>

<!-- Script pour afficher/masquer le mot de passe -->
<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('mdp');
    const eyeIcon = document.getElementById('eyeIcon');

    togglePassword.addEventListener('click', () => {
        const isPassword = passwordInput.type === 'password';
        passwordInput.type = isPassword ? 'text' : 'password';
        eyeIcon.src = isPassword 
            ? "{{ asset('images/eye.png') }}" 
            : "{{ asset('images/eye-slash.png') }}";
    });
</script>
@endsection
