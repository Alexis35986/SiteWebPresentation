@extends('layouts.app')

@section('title', 'Laisser un avis')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-b from-gray-100 to-white py-12 px-4">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl p-8">
        <h2 class="text-3xl font-extrabold text-gray-900 mb-6 text-center drop-shadow-sm">💬 Laissez votre avis</h2>

        <form method="POST" action="{{ route('avis.store') }}">
            @csrf

            <!-- Note -->
            <div class="mb-6">
                <label class="block text-gray-700 mb-2 font-medium">Votre note :</label>
                <select name="note" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 transition-all duration-300" required>
                    <option value="">Sélectionnez une note</option>
                    @for ($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}">{{ $i }} ★</option>
                    @endfor
                </select>
                @error('note')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Commentaire -->
            <div class="mb-6">
                <label class="block text-gray-700 mb-2 font-medium">Commentaire :</label>
                <textarea name="commentaire" rows="5" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 transition-all duration-300" required>{{ old('commentaire') }}</textarea>
                @error('commentaire')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Bouton -->
            <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-blue-600 hover:to-indigo-600 text-white font-semibold py-3 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 text-lg">
                Publier mon avis
            </button>
        </form>

        <!-- Note explicative -->
        <p class="mt-6 text-center text-gray-500 text-sm italic">
            Votre avis aidera d'autres utilisateurs et nous permettra d'améliorer nos services.
        </p>
    </div>
</div>
@endsection
