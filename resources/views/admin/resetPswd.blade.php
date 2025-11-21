@extends('layouts.app')

@section('title', 'Réinitialiser mot de passe')

@section('content')

<div class="min-h-screen flex items-center justify-center px-6 py-32">

    <div class="absolute inset-0 bg-gradient-to-br from-[#1a1a1c] via-[#111113] to-black opacity-95"></div>

    <div class="relative w-full max-w-xl bg-white/5 p-10 rounded-3xl backdrop-blur-xl border border-white/10">

        <h1 class="text-3xl text-white font-semibold mb-8 text-center">
            Réinitialiser le mot de passe de  
            <span class="text-[#ff7a1a]">{{ $user->firstname }} {{ $user->name }}</span>
        </h1>

        <form method="POST" action="{{ route('admin.users.resetPasswordManual', $user->id) }}">
            @csrf

            <label class="text-white block mb-2">Nouveau mot de passe</label>
            <input type="password" name="password"
                   class="w-full bg-black/30 border border-white/10 text-white rounded-xl px-4 py-3 mb-4"
                   required>

            <label class="text-white block mb-2">Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation"
                   class="w-full bg-black/30 border border-white/10 text-white rounded-xl px-4 py-3 mb-6"
                   required>

            <button class="w-full bg-[#ff7a1a] hover:bg-[#ff8a33] text-black font-semibold px-5 py-3 
                           rounded-xl transition">
                🔒 Modifier le mot de passe
            </button>
        </form>

        <a href="{{ route('admin.index') }}"
           class="block text-center mt-6 text-white/70 hover:text-white transition">
            ⬅ Retour à l'administration
        </a>

    </div>

</div>

@endsection
