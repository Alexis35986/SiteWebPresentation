@extends('layouts.app')

@section('title', 'Activer la double authentification')

@section('content')

@php
    $labelBase = "block text-sm font-medium text-white mb-2";
    $inputBase = "w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 
                  text-white placeholder-white/40 focus:ring-2 focus:ring-[#ff7a1a]
                  focus:outline-none transition shadow-sm hover:shadow-md";
@endphp

<div class="min-h-screen flex items-center justify-center relative overflow-hidden px-6 py-24">

    <!-- Fond sombre -->
    <div class="absolute inset-0 bg-gradient-to-br from-[#1a1a1c] via-[#111113] to-black opacity-95"></div>

    <!-- Halo orange gauche -->
    <div class="absolute -left-40 top-1/3 w-[450px] h-[450px] bg-[#ff7a1a]/25 blur-[150px] rounded-full"></div>

    <!-- Halo orange droite -->
    <div class="absolute -right-36 bottom-20 w-[350px] h-[350px] bg-[#ff7a1a]/20 blur-[150px] rounded-full"></div>

    <!-- Card -->
    <div class="relative bg-[#1f1f23]/70 backdrop-blur-2xl border border-white/10 
                shadow-[0_20px_60px_-10px_rgba(0,0,0,0.9)] rounded-3xl p-10 w-full max-w-md">

        <h3 class="text-3xl font-light text-white mb-8 text-center">
            Activez votre double authentification
        </h3>

        <p class="text-center text-white mb-4">
            Scannez ce QR code avec <strong>Google Authenticator</strong> :
        </p>

        <div class="flex justify-center mb-6">
            {!! $qrCode !!}
        </div>

        <p class="text-center text-gray-400 mb-8">
            Ensuite, entrez le code à 6 chiffres généré par l’application pour confirmer.
        </p>

        <!-- auth.enable2fa -->
<form method="POST" action="{{ route('2fa.enable.verify') }}" class="space-y-7">
    @csrf

    <!-- Code 2FA -->
    <div class="relative">
        <label for="code" class="{{ $labelBase }}">Code 2FA</label>

        <input type="text" name="code" id="code" required
               class="{{ $inputBase }} pr-12" placeholder="Code généré" maxlength="6">

        <p class="text-xs text-gray-400 mt-2 leading-relaxed">
            🔒 Entrez le code à 6 chiffres généré par l’application Google Authenticator.
        </p>
    </div>

    <!-- Bouton -->
    <button type="submit"
            class="w-full bg-[#ff7a1a] hover:bg-[#ff8a33] text-black font-semibold py-3 px-6
                   rounded-xl shadow-lg shadow-black/40 transition duration-300">
        Vérifier et activer
    </button>

    <!-- Bouton : Passer cette étape -->
<a href="{{ route('2fa.skip') }}"
   class="w-full block text-center bg-gray-600 hover:bg-gray-700 text-white font-semibold py-3 px-6
          rounded-xl shadow-lg shadow-black/40 transition duration-300 mt-4">
    Passer cette étape
</a>

</form>

    </div>
</div>

@endsection
