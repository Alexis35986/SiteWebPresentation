@extends('layouts.app')

@section('title', 'Mon Espace')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-[#121214] pt-32 pb-16 px-4 relative overflow-hidden">

    <!-- Dégradé lumineux décoratif -->
    <div class="absolute inset-0 bg-gradient-to-br from-[#1f1f22] via-[#171719] to-black opacity-70"></div>

    <!-- Halo lumineux gauche -->
    <div class="absolute -left-32 top-1/3 w-96 h-96 bg-[#ff7a1a]/20 blur-[140px] rounded-full"></div>

    <!-- Halo lumineux droit -->
    <div class="absolute -right-24 bottom-20 w-80 h-80 bg-indigo-500/20 blur-[120px] rounded-full"></div>

    <!-- Conteneur principal -->
    <div class="relative bg-[#1e1e21]/80 backdrop-blur-xl border border-white/5 rounded-3xl 
                shadow-[0_20px_60px_-15px_rgba(0,0,0,0.7)] 
                max-w-3xl w-full p-12 transform transition duration-500 hover:-translate-y-1">

        <h1 class="text-5xl font-light text-white tracking-wide text-center mb-10">
            Bienvenue, <span class="text-[#ff7a1a]">{{ $user->firstname }}</span>
        </h1>

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="mb-4 px-4 py-3 rounded-xl bg-green-600/20 border border-green-600/40 text-green-300 text-center">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 px-4 py-3 rounded-xl bg-red-600/20 border border-red-600/40 text-red-300 text-center">
                {{ session('error') }}
            </div>
        @endif

        {{-- FORMULAIRE --}}
        <form action="{{ route('users.update') }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                
                <!-- Prénom -->
                <div>
                    <label class="text-gray-300 text-sm">Prénom</label>
                    <input type="text" name="firstname" value="{{ old('firstname', $user->firstname) }}"
                           class="mt-1 w-full bg-[#2a2a2e] text-white border border-white/10 rounded-xl px-4 py-3 
                                  focus:ring-2 focus:ring-[#ff7a1a] outline-none transition">
                    @error('firstname')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nom -->
                <div>
                    <label class="text-gray-300 text-sm">Nom</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}"
                           class="mt-1 w-full bg-[#2a2a2e] text-white border border-white/10 rounded-xl px-4 py-3 
                                  focus:ring-2 focus:ring-[#ff7a1a] outline-none transition">
                    @error('name')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Email -->
            <div>
                <label class="text-gray-300 text-sm">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                       class="mt-1 w-full bg-[#2a2a2e] text-white border border-white/10 rounded-xl px-4 py-3 
                              focus:ring-2 focus:ring-[#ff7a1a] outline-none transition">
                @error('email')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Téléphone -->
            <div>
                <label class="text-gray-300 text-sm">Téléphone</label>
                <input type="text" name="tel" value="{{ old('tel', $user->tel) }}"
                       class="mt-1 w-full bg-[#2a2a2e] text-white border border-white/10 rounded-xl px-4 py-3 
                              focus:ring-2 focus:ring-[#ff7a1a] outline-none transition">
                @error('tel')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Mot de passe -->
            <div>
                <label class="text-gray-300 text-sm">Mot de passe</label>
                <div class="flex items-center gap-3">
                    <input type="password" value="********" disabled
                           class="w-full bg-[#2a2a2e] text-gray-400 border border-white/10 rounded-xl px-4 py-3 cursor-not-allowed">
                    <button type="button" id="editPasswordBtn"
                            class="bg-[#ff7a1a] hover:bg-[#e56a0f] text-white px-4 py-2 rounded-xl transition">
                        Modifier
                    </button>
                </div>

                <div id="passwordFields" class="hidden mt-4 space-y-3">
                    <input type="password" name="password" placeholder="Nouveau mot de passe"
                           class="w-full bg-[#2a2a2e] text-white border border-white/10 rounded-xl px-4 py-3 focus:ring-2 focus:ring-[#ff7a1a]">
                    <input type="password" name="password_confirmation" placeholder="Confirmer mot de passe"
                           class="w-full bg-[#2a2a2e] text-white border border-white/10 rounded-xl px-4 py-3 focus:ring-2 focus:ring-[#ff7a1a]">
                </div>
            </div>

            <!-- Formulaire principal de mise à jour du profil -->
<form action="{{ route('users.update') }}" method="POST" class="space-y-8">
    @csrf
    @method('PUT')
    <!-- ... tous les champs ... -->
    <div class="flex gap-4 pt-4">
        <button type="submit" class="flex-1 bg-[#ff7a1a] ...">Enregistrer</button>
        <a href="{{ route('users.logout') }}" class="px-6 py-3 bg-gray-600 ...">Déconnexion</a>
    </div>
</form>

<!-- Formulaire 2FA -->
<div class="mt-6">
    @if($user->two_factor_enabled)
        <form action="{{ route('2fa.disable.byuser') }}" method="POST">
            @csrf
            <button type="submit" class="bg-red-600 text-white py-2 px-4 rounded-lg hover:bg-red-700">
                Désactiver la double authentification
            </button>
        </form>
    @else
        <a href="{{ route('2fa.enable.byuser') }}" class="bg-[#ff7a1a] text-black py-2 px-4 rounded-lg hover:bg-[#ff8a33]">
            Activer la double authentification
        </a>
    @endif
</div>


            
        </form>

        <!-- SUPPRESSION -->
        <div class="mt-10 text-center">
            <form action="{{ route('users.destroy') }}" method="POST" id="deleteAccountForm">
                @csrf
                @method('DELETE')
                <button type="button"
                    onclick="confirmDelete()"
                    class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-xl transition">
                    Supprimer mon compte
                </button>
            </form>
        </div>

    </div>
</div>

<!-- Script -->
<script>
    const editBtn = document.getElementById('editPasswordBtn');
    const passwordFields = document.getElementById('passwordFields');

    if (editBtn) {
        editBtn.addEventListener('click', () => {
            passwordFields.classList.toggle('hidden');
            editBtn.classList.add('hidden');
        });
    }

    function confirmDelete() {
        if (confirm('⚠️ Êtes-vous sûr de vouloir supprimer votre compte ? Cette action est irréversible.')) {
            document.getElementById('deleteAccountForm').submit();
        }
    }
</script>
@endsection
