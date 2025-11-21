@extends('layouts.app')

@section('title', 'Mot de passe oublié')

@section('content')

<div class="min-h-screen flex items-center justify-center relative overflow-hidden pt-32 pb-20 px-6">

    <!-- Fond sombre -->
    <div class="absolute inset-0 bg-gradient-to-br from-[#1a1a1c] via-[#111113] to-black opacity-95"></div>

    <!-- Halo orange gauche -->
    <div class="absolute -left-40 top-1/3 w-[450px] h-[450px] bg-[#ff7a1a]/25 blur-[150px] rounded-full"></div>

    <!-- Halo orange droit -->
    <div class="absolute -right-32 bottom-20 w-[350px] h-[350px] bg-[#ff7a1a]/20 blur-[150px] rounded-full"></div>


    <!-- CARD -->
    <div class="relative bg-[#1f1f23]/70 backdrop-blur-2xl border border-white/10 rounded-3xl 
                shadow-[0_20px_60px_-10px_rgba(0,0,0,0.9)] overflow-hidden w-full max-w-md p-10">

        <h3 class="text-3xl font-light text-white mb-6 text-center">
            Réinitialisation du mot de passe
        </h3>

        <!-- ERREUR -->
        @if($errors->any())
            <div class="mb-4 px-4 py-3 rounded-xl bg-red-500/20 border border-red-700 text-red-400 text-center">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-white mb-1">
                    Adresse e-mail
                </label>

                <input type="email" id="email" name="email" required
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white 
                              placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-[#ff7a1a] 
                              transition shadow-sm hover:shadow-md">
            </div>

            <!-- Bouton -->
            <button type="submit"
                    class="w-full bg-[#ff7a1a] hover:bg-[#ff8a33] text-black font-semibold 
                           px-6 py-3 rounded-xl shadow-lg shadow-black/40 transition-all duration-300">
                Continuer
            </button>
        </form>

        <!-- Lien retour -->
        <div class="text-center mt-6">
            <a href="{{ route('connect') }}" 
               class="text-[#ff7a1a] hover:text-[#ff8a33] transition font-medium">
                Retour à la connexion
            </a>
        </div>

    </div>

</div>

@endsection
