@extends('layouts.app')

@section('title', 'Commencez votre projet')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100 py-12 px-4 sm:px-6 lg:px-8">
    <div class="bg-white shadow-2xl rounded-3xl overflow-hidden grid grid-cols-1 md:grid-cols-2 max-w-5xl w-full">
        
        <!-- Image à gauche -->
        <div class="relative">
            <img src="{{ asset('images/imageInscription.png') }}" 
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
            <h3 class="text-2xl font-bold text-gray-800 mb-6 text-center">Inscription</h3>
            <form action="{{ route('users.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Prénom -->
                <div>
                    <label for="firstname" class="block text-sm font-semibold text-gray-700 mb-1">Prénom</label>
                    <input type="text" id="firstname" name="firstname" placeholder="Votre prénom" required
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm hover:shadow-md"
                           value="{{ old('firstname') }}">
                    @error('firstname')
                        <p class="text-red-600 small-error mt-4">{{ $message }}</p> <!-- Appliquer la classe small-error avec un espacement plus grand -->
                    @enderror
                </div>

                <!-- Nom -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Nom</label>
                    <input type="text" id="name" name="name" placeholder="Votre nom" required
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm hover:shadow-md"
                           value="{{ old('name') }}">
                    @error('name')
                        <p class="text-red-600 small-error mt-4">{{ $message }}</p> <!-- Appliquer la classe small-error avec un espacement plus grand -->
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                    <input type="email" id="email" name="email" placeholder="Votre email" required
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm hover:shadow-md"
                           value="{{ old('email') }}">
                    @error('email')
                        <p class="text-red-600 small-error mt-4">{{ $message }}</p> <!-- Appliquer la classe small-error avec un espacement plus grand -->
                    @enderror
                </div>

                <!-- Téléphone -->
                <div>
                    <label for="tel" class="block text-sm font-semibold text-gray-700 mb-1">Numéro de téléphone</label>
                    <input type="text" id="tel" name="tel" placeholder="Votre numéro de téléphone" required
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm hover:shadow-md"
                           value="{{ old('tel') }}">
                    @error('tel')
                        <p class="text-red-600 small-error mt-4">{{ $message }}</p> <!-- Appliquer la classe small-error avec un espacement plus grand -->
                    @enderror
                </div>

                <!-- Mot de passe -->
<div class="relative">
    <label for="mdp" class="block text-sm font-semibold text-gray-700 mb-1">Mot de passe</label>
    <div class="relative">
        <input type="password" id="mdp" name="mdp" placeholder="Votre mot de passe" required
               class="w-full border border-gray-300 rounded-xl px-4 py-3 pr-12 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm hover:shadow-md">
        
        <!-- Icône œil -->
        <button type="button" onclick="togglePassword('mdp', 'eyeIcon1')" 
                class="absolute right-3 top-1/2 transform -translate-y-1/2 flex items-center justify-center">
            <img id="eyeIcon1" 
                 src="{{ asset('images/eye-slash.png') }}" 
                 alt="Afficher le mot de passe" 
                 class="w-6 h-6 opacity-70 hover:opacity-100 transition">
        </button>
    </div>
    @error('mdp')
        <p class="text-red-600 small-error mt-4">{{ $message }}</p> <!-- Appliquer la classe small-error avec un espacement plus grand -->
    @enderror
</div>


                <!-- Confirmation mot de passe -->
                <div class="relative mt-4">
                    <label for="mdp_confirmation" class="block text-sm font-semibold text-gray-700 mb-1">Confirmez votre mot de passe</label>
                    <input type="password" id="mdp_confirmation" name="mdp_confirmation" placeholder="Confirmez votre mot de passe" required
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 pr-12 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm hover:shadow-md">
                    
                    <!-- Icône œil légèrement plus bas -->
                    <button type="button" onclick="togglePassword('mdp_confirmation', 'eyeIcon2')" 
                            class="absolute right-3 top-1/2 transform -translate-y-[1%] flex items-center justify-center">
                        <img id="eyeIcon2" 
                             src="{{ asset('images/eye-slash.png') }}" 
                             alt="Afficher le mot de passe" 
                             class="w-6 h-6 opacity-70 hover:opacity-100 transition">
                    </button>
                </div>

                <!-- Script pour afficher/masquer les mots de passe -->
                <script>
                function togglePassword(inputId, iconId) {
                    const input = document.getElementById(inputId);
                    const icon = document.getElementById(iconId);
                    const isPassword = input.type === 'password';
                    input.type = isPassword ? 'text' : 'password';
                    icon.src = isPassword 
                        ? "{{ asset('images/eye.png') }}" 
                        : "{{ asset('images/eye-slash.png') }}";
                }
                </script>

                <!-- Bouton -->
                <div class="pt-2 text-center">
                    <button type="submit"
                            class="w-full bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-semibold px-6 py-3 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300">
                        S'inscrire
                    </button>
                </div>
            </form>

            @if(session('success'))
                <p class="text-green-600 text-center mt-5 font-medium">{{ session('success') }}</p>
            @endif
        </div>
    </div>
</div>
@endsection
