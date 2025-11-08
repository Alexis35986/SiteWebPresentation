@extends('layouts.app')

@section('title', 'Mon Espace')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-b from-purple-100 to-blue-200 py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">

    <!-- Bulles animées en arrière-plan -->
    <div class="absolute top-0 left-0 w-32 h-32 bg-purple-200 rounded-full opacity-30 animate-bounce-slow"></div>
    <div class="absolute bottom-16 right-20 w-40 h-40 bg-blue-300 rounded-full opacity-20 animate-spin-slow"></div>

    <!-- Formulaire principal -->
    <div class="bg-white shadow-xl rounded-3xl overflow-hidden max-w-3xl w-full transform transition-transform hover:scale-105 duration-500 shadow-lg ring-2 ring-gray-200">
        <div class="p-12 space-y-8">

            <h1 class="text-4xl font-bold text-gray-800 mb-6 text-center animate-slide-in">
                Bienvenue, {{ $user->firstname }} !
            </h1>

            {{-- Messages flash --}}
            @if(session('success'))
                <div class="mb-4 px-4 py-3 rounded-lg bg-green-50 border border-green-200 text-green-700 text-center">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-center">
                    {{ session('error') }}
                </div>
            @endif

            {{-- 🔹 FORMULAIRE DE MISE À JOUR --}}
            <form action="{{ route('users.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Prénom -->
                    <div class="relative group">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Prénom</label>
                        <input type="text" name="firstname" value="{{ old('firstname', $user->firstname) }}"
                               class="w-full rounded-xl border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all ease-in-out duration-200 shadow-md hover:shadow-lg">
                        @error('firstname')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nom -->
                    <div class="relative group">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                               class="w-full rounded-xl border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all ease-in-out duration-200 shadow-md hover:shadow-lg">
                        @error('name')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Email -->
                <div class="relative group">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}"
                           class="w-full rounded-xl border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all ease-in-out duration-200 shadow-md hover:shadow-lg">
                    @error('email')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Téléphone -->
<div class="relative group">
    <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
    <input type="text" name="tel" value="{{ old('tel', $user->tel) }}"
           class="w-full rounded-xl border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all ease-in-out duration-200 shadow-md hover:shadow-lg">
    @error('tel')
        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>


                <!-- Mot de passe avec bouton modifier -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
                    <div class="flex items-center gap-4 mb-2">
                        <input type="password" value="********" disabled
                               class="w-full rounded-xl border border-gray-200 px-4 py-2 bg-gray-100 cursor-not-allowed shadow-md">
                        <button type="button" id="editPasswordBtn"
                                class="bg-gray-500 hover:bg-gray-600 text-white font-semibold px-4 py-2 rounded-xl shadow-md transition duration-300">
                            Modifier
                        </button>
                    </div>

                    <!-- Champs mot de passe cachés -->
                    <div id="passwordFields" class="hidden space-y-2">
                        <input type="password" name="password" placeholder="Nouveau mot de passe"
                               class="w-full rounded-xl border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <input type="password" name="password_confirmation" placeholder="Confirmer mot de passe"
                               class="w-full rounded-xl border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    @error('password')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Boutons d'action -->
                <div class="flex items-center justify-between gap-4 mt-6">
                    <button type="submit"
                        class="flex-1 bg-gradient-to-r from-indigo-600 to-indigo-500 text-white font-semibold py-3 px-6 rounded-xl shadow-md hover:shadow-xl transition duration-300 transform hover:-translate-y-1">
                        Enregistrer les modifications
                    </button>

                    <a href="{{ route('users.logout') }}"
                       class="inline-block bg-gray-600 hover:bg-gray-700 text-white font-semibold px-6 py-3 rounded-xl shadow-md transition duration-300">
                        Déconnexion
                    </a>
                </div>
            </form> {{-- 🔸 FIN du formulaire principal --}}

            <!-- 🔹 FORMULAIRE DE SUPPRESSION (séparé) -->
            <div class="mt-8 text-center">
                <form action="{{ route('users.destroy') }}" method="POST" id="deleteAccountForm">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                        class="bg-red-600 hover:bg-red-700 text-white font-semibold px-6 py-3 rounded-xl shadow-md transition duration-300"
                        onclick="confirmDelete()">
                        Supprimer mon compte
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>

<!-- Script pour afficher les champs mot de passe -->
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

<style>
@keyframes bounce-slow {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
}
.animate-bounce-slow { animation: bounce-slow 8s ease-in-out infinite; }

@keyframes spin-slow { 0% { transform: rotate(0deg);} 100% { transform: rotate(360deg);} }
.animate-spin-slow { animation: spin-slow 20s linear infinite; }

@keyframes slide-in { 0% { opacity: 0; transform: translateY(-20px);} 100% { opacity: 1; transform: translateY(0);} }
.animate-slide-in { animation: slide-in 1s ease-out forwards; }
</style>
@endsection
