@extends('layouts.app')

@section('title', 'Vérification 2FA')

@section('content')
<div class="max-w-4xl mx-auto py-16 px-4">

    <div class="rounded-3xl p-10 shadow-2xl border border-white/20
                bg-gradient-to-br from-blue-500/20 to-blue-700/20
                backdrop-blur-xl">

        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-6 text-center drop-shadow">
            Vérification à deux facteurs
        </h1>

        <p class="text-gray-700 dark:text-gray-200 text-center mb-10 leading-relaxed">
            Saisissez le code de validation <strong>à 6 chiffres</strong> généré par votre application
            <span class="font-semibold">Google Authenticator</span>.
        </p>

        <form action="{{ route('2fa.verify') }}" method="POST" class="space-y-6 max-w-md mx-auto">
            @csrf

            <!-- Champ Code -->
            <div>
                <label for="code" class="block text-sm font-semibold text-gray-800 dark:text-gray-100 mb-2">
                    Code 2FA
                </label>

                <input type="text" id="code" name="code" maxlength="6"
                       class="w-full px-5 py-3 border border-gray-300/40 rounded-2xl 
                              bg-white/40 dark:bg-gray-800/40 backdrop-blur-md
                              focus:ring-2 focus:ring-blue-500 focus:outline-none
                              text-xl tracking-[0.4em] text-center font-semibold">
            </div>

            <!-- Erreur -->
            @if(session('error'))
                <p class="text-red-600 font-medium text-center">{{ session('error') }}</p>
            @endif

            <!-- Bouton -->
            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold 
                           px-6 py-3 rounded-2xl shadow-lg transition">
                Vérifier
            </button>
        </form>

    </div>

</div>
@endsection
