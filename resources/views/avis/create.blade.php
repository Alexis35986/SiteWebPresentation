@extends('layouts.app')

@section('title', 'Laisser un avis')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-[#121214] pt-32 pb-16 px-4 relative overflow-hidden">

    <!-- Fond dégradé sombre -->
    <div class="absolute inset-0 bg-gradient-to-br from-[#1f1f22] via-[#171719] to-black opacity-70"></div>

    <!-- Halo gauche -->
    <div class="absolute -left-32 top-1/3 w-96 h-96 bg-[#ff7a1a]/20 blur-[140px] rounded-full"></div>

    <!-- Halo droit -->
    <div class="absolute -right-24 bottom-20 w-80 h-80 bg-indigo-500/20 blur-[120px] rounded-full"></div>

    <!-- Conteneur Glass -->
    <div class="relative w-full max-w-lg bg-[#1e1e21]/80 backdrop-blur-xl border border-white/5 rounded-3xl
                p-10 shadow-[0_20px_60px_-15px_rgba(0,0,0,0.7)]">

        <h2 class="text-center text-4xl font-light text-white tracking-wide mb-10">
            💬 <span class="text-[#ff7a1a]">Laissez</span> votre avis
        </h2>

        <form method="POST" action="{{ route('avis.store') }}">
            @csrf

            <!-- Note -->
            <div class="mb-6">
                <label class="block text-gray-300 text-sm mb-2">Votre note :</label>
                <select name="note"
                    class="w-full bg-[#2a2a2e] text-white border border-white/10 rounded-xl px-4 py-3 
                           focus:ring-2 focus:ring-[#ff7a1a] outline-none transition">
                    <option value="">Sélectionnez une note</option>
                    @for ($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}">{{ $i }} ★</option>
                    @endfor
                </select>
                @error('note')
                    <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Commentaire -->
            <div class="mb-6">
                <label class="block text-gray-300 text-sm mb-2">Commentaire :</label>
                <textarea name="commentaire" rows="5"
                    class="w-full bg-[#2a2a2e] text-white border border-white/10 rounded-xl px-4 py-3 
                           focus:ring-2 focus:ring-[#ff7a1a] outline-none transition"
                           required>{{ old('commentaire') }}</textarea>
                @error('commentaire')
                    <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Bouton -->
            <button type="submit"
                class="w-full bg-[#ff7a1a] hover:bg-[#e56a0f] text-white font-semibold py-3 rounded-xl 
                       shadow-lg shadow-black/30 transition-all duration-300 text-lg flex justify-center items-center"
                onclick="disableSubmit(this)">
                Publier mon avis
            </button>
        </form>

        <p class="mt-6 text-center text-gray-400 text-sm italic">
            Votre avis nous aide à améliorer nos services ✨
        </p>

    </div>
</div>

<script>
function disableSubmit(button) {
    button.disabled = true;
    button.textContent = 'Envoi en cours...';
    button.classList.add('opacity-50', 'cursor-not-allowed');
    button.form.submit();
}
</script>

@endsection
