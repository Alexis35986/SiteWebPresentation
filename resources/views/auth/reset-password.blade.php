@extends('layouts.app')

@section('title', 'Réinitialiser le mot de passe')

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
            Réinitialiser le mot de passe
        </h3>

        @if($errors->any())
            <div class="mb-6 px-4 py-3 rounded-xl bg-red-500/20 border border-red-700 text-red-400 text-center">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="space-y-7">
            @csrf

            <!-- Mot de passe -->
            <div class="relative">
                <label for="mdp" class="{{ $labelBase }}">Mot de passe</label>

                <input type="password" id="mdp" name="password"
                       class="{{ $inputBase }} pr-12"
                       placeholder="Votre mot de passe" required>

                <!-- Bouton toggle -->
                <button type="button" 
                        id="toggleMdp" 
                        class="absolute inset-y-0 right-4 flex items-center opacity-70 hover:opacity-100 transition translate-y-[-10px]">

                    <svg id="iconMdp" xmlns="http://www.w3.org/2000/svg" fill="none" 
                         viewBox="0 0 24 24" stroke="currentColor" 
                         class="w-6 h-6 text-white transition-all duration-200">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M3.98 8.223C5.944 5.698 8.833 4 12 4c3.167 0 6.056 1.698 8.02 4.223a4.992 4.992 0 010 7.554C18.056 18.302 15.167 20 12 20c-3.167 0-6.056-1.698-8.02-4.223a4.992 4.992 0 010-7.554z"/>
                        <circle cx="12" cy="12" r="3" stroke-width="1.5"></circle>
                    </svg>
                </button>

                <p class="text-xs text-gray-400 mt-2 leading-relaxed">
                    🔒 Minimum 8 caractères, comprenant majuscule, minuscule, chiffre et caractère spécial.
                </p>
            </div>

            <!-- Confirmation -->
            <div class="relative">
                <label for="mdp_confirmation" class="{{ $labelBase }}">Confirmez votre mot de passe</label>

                <input type="password" id="mdp_confirmation" name="password_confirmation"
                       class="{{ $inputBase }} pr-12"
                       placeholder="Confirmez votre mot de passe" required>

                <!-- Bouton toggle -->
                <button type="button" 
                        id="toggleMdp2" 
                        class="absolute inset-y-0 right-4 flex items-center opacity-70 hover:opacity-100 transition translate-y-[10px]">

                    <svg id="iconMdp2" xmlns="http://www.w3.org/2000/svg" fill="none" 
                         viewBox="0 0 24 24" stroke="currentColor" 
                         class="w-6 h-6 text-white transition-all duration-200">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M3.98 8.223C5.944 5.698 8.833 4 12 4c3.167 0 6.056 1.698 8.02 4.223a4.992 4.992 0 010 7.554C18.056 18.302 15.167 20 12 20c-3.167 0-6.056-1.698-8.02-4.223a4.992 4.992 0 010-7.554z"/>
                        <circle cx="12" cy="12" r="3" stroke-width="1.5"></circle>
                    </svg>
                </button>
            </div>

            <!-- Bouton -->
            <button type="submit"
                    class="w-full bg-[#ff7a1a] hover:bg-[#ff8a33] text-black font-semibold py-3 px-6
                           rounded-xl shadow-lg shadow-black/40 transition duration-300">
                Réinitialiser le mot de passe
            </button>
        </form>
    </div>
</div>

<!-- Script toggle -->
<script>
function addToggle(buttonId, inputId, iconId) {
    const button = document.getElementById(buttonId);
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);

    button.addEventListener('click', () => {
        const isPassword = input.type === "password";
        input.type = isPassword ? "text" : "password";

        icon.innerHTML = isPassword
            ? `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M4.5 4.5l15 15M3.98 8.223C5.944 5.698 8.833 4 12 4c2.02 0 3.938.56 5.58 1.607M20.02 15.777C18.056 18.302 15.167 20 12 20c-2.02 0-3.938-.56-5.58-1.607"/>`
            : `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M3.98 8.223C5.944 5.698 8.833 4 12 4c3.167 0 6.056 1.698 8.02 4.223a4.992 4.992 0 010 7.554C18.056 18.302 15.167 20 12 20c-3.167 0-6.056-1.698-8.02-4.223a4.992 4.992 0 010-7.554z"/>
               <circle cx="12" cy="12" r="3" stroke-width="1.5"></circle>`;
    });
}

addToggle("toggleMdp", "mdp", "iconMdp");
addToggle("toggleMdp2", "mdp_confirmation", "iconMdp2");
</script>

@endsection
