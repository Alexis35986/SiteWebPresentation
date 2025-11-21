@extends('layouts.app')

@section('title', 'Commencez votre projet')

@section('content')

<div class="min-h-screen flex items-center justify-center relative overflow-hidden pt-32 pb-20 px-6">

    <!-- Fond sombre -->
    <div class="absolute inset-0 bg-gradient-to-br from-[#1a1a1c] via-[#111113] to-black opacity-95"></div>

    <!-- Halo orange gauche -->
    <div class="absolute -left-40 top-1/3 w-[450px] h-[450px] bg-[#ff7a1a]/25 blur-[150px] rounded-full"></div>

    <!-- Halo orange droit -->
    <div class="absolute -right-32 bottom-20 w-[350px] h-[350px] bg-[#ff7a1a]/20 blur-[150px] rounded-full"></div>

    <div class="relative bg-[#1f1f23]/70 backdrop-blur-2xl border border-white/10 rounded-3xl 
                shadow-[0_20px_60px_-10px_rgba(0,0,0,0.9)] overflow-hidden 
                grid grid-cols-1 md:grid-cols-2 max-w-5xl w-full">

        <!-- Image gauche -->
        <div class="relative">
            <img src="{{ asset('images/imageInscription.png') }}" 
                alt="Projet WebCrea"
                class="w-full h-full object-cover opacity-90 transition-transform duration-700 hover:scale-110">

            <div class="absolute inset-0 bg-gradient-to-r from-black/60 to-transparent"></div>

            <div class="absolute bottom-6 left-6 text-white drop-shadow-2xl">
                <h2 class="text-3xl font-light">Commencez votre projet dès aujourd’hui</h2>
                <p class="mt-2 text-lg text-white/80">Rejoignez notre plateforme et développez vos idées.</p>
            </div>
        </div>

        <!-- Formulaire -->
        <div class="p-10 flex flex-col justify-center">

            <h3 class="text-3xl font-light text-white mb-10 text-center tracking-wide">
                Inscription
            </h3>

            <form action="{{ route('users.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Champ générique -->
                @php
                    $inputBase = "w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3
                                  text-white placeholder-white/40 focus:outline-none
                                  focus:ring-2 focus:ring-[#ff7a1a] transition
                                  shadow-sm hover:shadow-md";
                    $labelBase = "block text-sm font-medium text-white mb-1";
                @endphp

                <!-- Prénom -->
                <div>
                    <label for="firstname" class="{{ $labelBase }}">Prénom</label>
                    <input type="text" id="firstname" name="firstname"
                           class="{{ $inputBase }}"
                           placeholder="Votre prénom" required value="{{ old('firstname') }}">
                    @error('firstname')
                        <p class="text-red-500 small-error mt-3">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nom -->
                <div>
                    <label for="name" class="{{ $labelBase }}">Nom</label>
                    <input type="text" id="name" name="name"
                           class="{{ $inputBase }}"
                           placeholder="Votre nom" required value="{{ old('name') }}">
                    @error('name')
                        <p class="text-red-500 small-error mt-3">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="{{ $labelBase }}">Email</label>
                    <input type="email" id="email" name="email"
                           class="{{ $inputBase }}"
                           placeholder="Votre email" required value="{{ old('email') }}">
                    @error('email')
                        <p class="text-red-500 small-error mt-3">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Téléphone -->
                <div>
                    <label for="tel" class="{{ $labelBase }}">Numéro de téléphone</label>
                    <input type="text" id="tel" name="tel"
                           class="{{ $inputBase }}"
                           placeholder="Votre numéro de téléphone" required value="{{ old('tel') }}">
                    @error('tel')
                        <p class="text-red-500 small-error mt-3">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Mot de passe -->
<div class="relative">
    <label for="mdp" class="{{ $labelBase }}">Mot de passe</label>

    <input type="password" id="mdp" name="mdp"
           class="{{ $inputBase }} pr-12"
           placeholder="Votre mot de passe" required>

    <!-- Bouton toggle -->
    <button type="button" 
            id="toggleMdp" 
            class="absolute inset-y-0 right-4 flex items-center opacity-70 hover:opacity-100 transition translate-y-[10px]">

        <svg id="iconMdp" xmlns="http://www.w3.org/2000/svg" fill="none" 
             viewBox="0 0 24 24" stroke="currentColor" 
             class="w-6 h-6 text-white transition-all duration-200">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                  d="M3.98 8.223C5.944 5.698 8.833 4 12 4c3.167 0 6.056 1.698 8.02 4.223a4.992 4.992 0 010 7.554C18.056 18.302 15.167 20 12 20c-3.167 0-6.056-1.698-8.02-4.223a4.992 4.992 0 010-7.554z"/>
            <circle cx="12" cy="12" r="3" stroke-width="1.5"></circle>
        </svg>
    </button>
</div>

<!-- Confirmation -->
<div class="relative">
    <label for="mdp_confirmation" class="{{ $labelBase }}">Confirmez votre mot de passe</label>

    <input type="password" id="mdp_confirmation" name="mdp_confirmation"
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


<script>
function addToggle(buttonId, inputId, iconId) {
    const button = document.getElementById(buttonId);
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);

    button.addEventListener('click', () => {
        const isPassword = input.type === "password";
        input.type = isPassword ? "text" : "password";

        icon.innerHTML = isPassword
            ? `
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M4.5 4.5l15 15M3.98 8.223C5.944 5.698 8.833 4 12 4c2.02 0 3.938.56 5.58 1.607M20.02 15.777C18.056 18.302 15.167 20 12 20c-2.02 0-3.938-.56-5.58-1.607"/>
            `
            : `
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M3.98 8.223C5.944 5.698 8.833 4 12 4c3.167 0 6.056 1.698 8.02 4.223a4.992 4.992 0 010 7.554C18.056 18.302 15.167 20 12 20c-3.167 0-6.056-1.698-8.02-4.223a4.992 4.992 0 010-7.554z"/>
                <circle cx="12" cy="12" r="3" stroke-width="1.5"></circle>
            `;
    });
}

addToggle("toggleMdp", "mdp", "iconMdp");
addToggle("toggleMdp2", "mdp_confirmation", "iconMdp2");
</script>


                <!-- Script -->
                <script>
                    function togglePassword(id, icon) {
                        const input = document.getElementById(id);
                        const ic = document.getElementById(icon);
                        const isPass = input.type === "password";
                        input.type = isPass ? "text" : "password";
                        ic.src = isPass ? "{{ asset('images/eye.png') }}" : "{{ asset('images/eye-slash.png') }}";
                    }
                </script>

                <!-- Bouton -->
                <button type="submit"
                        class="w-full bg-[#ff7a1a] hover:bg-[#ff8a33] text-black font-semibold 
                               px-6 py-3 rounded-xl shadow-lg shadow-black/40 transition-all duration-300">
                    S'inscrire
                </button>

            </form>

            @if(session('success'))
                <p class="text-green-500 text-center mt-6">{{ session('success') }}</p>
            @endif
        </div>
    </div>
</div>

@endsection
