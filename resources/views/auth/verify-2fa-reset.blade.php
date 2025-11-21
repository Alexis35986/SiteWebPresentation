@extends('layouts.app')

@section('title', 'Vérification 2FA - Réinitialisation mot de passe')

@section('content')

<div class="min-h-screen flex items-center justify-center relative overflow-hidden px-6 py-24">

    <!-- Fond sombre -->
    <div class="absolute inset-0 bg-gradient-to-br from-[#1a1a1c] via-[#111113] to-black opacity-95"></div>

    <!-- Halo orange gauche -->
    <div class="absolute -left-40 top-1/3 w-[450px] h-[450px] bg-[#ff7a1a]/25 blur-[150px] rounded-full"></div>

    <!-- Halo orange droite -->
    <div class="absolute -right-32 bottom-20 w-[350px] h-[350px] bg-[#ff7a1a]/20 blur-[150px] rounded-full"></div>

    <!-- CARD -->
    <div class="relative bg-[#1f1f23]/70 backdrop-blur-2xl border border-white/10 rounded-3xl 
                shadow-[0_20px_60px_-10px_rgba(0,0,0,0.9)] overflow-hidden w-full max-w-lg p-10">

        <h3 class="text-3xl font-light text-white mb-6 text-center">
            Vérification à deux facteurs
        </h3>

        <p class="text-center mb-8 text-gray-300 leading-relaxed">
            Avant de réinitialiser votre mot de passe, veuillez entrer le code à 6 chiffres
            généré par votre application <strong class="text-white">Google Authenticator</strong>.
        </p>

        {{-- Messages --}}
        @if(session('error'))
            <div class="mb-4 px-4 py-3 rounded-xl bg-red-500/20 border border-red-700 text-red-400 text-center">
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="mb-4 px-4 py-3 rounded-xl bg-green-500/20 border border-green-700 text-green-300 text-center">
                {{ session('success') }}
            </div>
        @endif

        {{-- Formulaire --}}
        <form action="{{ route('password.verify2fa.verify') }}" method="POST" class="space-y-6">
            @csrf
            <input type="hidden" name="email" value="{{ $email ?? old('email') }}">

            <div>
                <label for="code" class="block text-sm font-medium text-white mb-1">Code 2FA</label>

                <input type="text" id="code" name="code" placeholder="Ex: 123456" required
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white 
                              placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-[#ff7a1a] 
                              transition shadow-sm hover:shadow-md">
            </div>

            <div class="text-center pt-4">
                <button type="submit"
                        class="w-full bg-[#ff7a1a] hover:bg-[#ff8a33] text-black font-semibold px-6 py-3 
                               rounded-xl shadow-lg shadow-black/40 transition duration-300">
                    Vérifier et continuer
                </button>
            </div>
        </form>

        <div class="text-center mt-6">
            <a href="{{ route('password.request') }}" 
               class="text-[#ff7a1a] hover:text-[#ff8a33] transition font-medium">
                Retour
            </a>
        </div>

    </div>

</div>

@endsection
