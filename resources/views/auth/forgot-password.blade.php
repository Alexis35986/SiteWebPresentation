@extends('layouts.app')

@section('title', 'Mot de passe oublié')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100 py-12 px-4">
    <div class="bg-white shadow-2xl rounded-3xl p-10 w-full max-w-md">
        <h3 class="text-2xl font-bold mb-6 text-center">Réinitialisation du mot de passe</h3>

        {{-- Message de succès --}}
        @if(session('success'))
            <div class="mb-4 px-4 py-3 rounded-lg bg-green-50 border border-green-200 text-green-700 text-center">
                {{ session('success') }}
            </div>
        @endif

        {{-- Affichage des erreurs --}}
        @if($errors->any())
            <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-center">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Formulaire de réinitialisation --}}
        <form action="{{ route('password.email') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <button type="submit"
                    class="w-full bg-blue-500 hover:bg-blue-600 text-white font-semibold py-3 px-6 rounded-xl transition">
                Recevoir le lien
            </button>
        </form>

        {{-- Lien retour accueil --}}
        <div class="text-center mt-4">
            <a href="{{ route('accueil') }}" class="text-blue-500 hover:underline">Retour à l'accueil</a>
        </div>
    </div>
</div>
@endsection
