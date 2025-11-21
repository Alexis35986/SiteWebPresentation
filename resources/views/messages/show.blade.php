@extends('layouts.app')

@section('title', $message->subject)

@section('content')

<div class="min-h-screen pt-32 pb-20 px-6 relative flex justify-center overflow-hidden">

    <!-- Fond sombre identique -->
    <div class="absolute inset-0 bg-gradient-to-br from-[#1a1a1d] via-[#111113] to-black opacity-90"></div>

    <!-- Halo orange gauche -->
    <div class="absolute -left-28 top-1/3 w-[420px] h-[420px] bg-[#ff7a1a]/25 blur-[150px] rounded-full"></div>

    <!-- Halo orange droit -->
    <div class="absolute -right-24 bottom-24 w-[350px] h-[350px] bg-[#ff7a1a]/20 blur-[150px] rounded-full"></div>

    <div class="relative w-full max-w-4xl">

        <!-- Carte -->
        <div class="bg-[#1f1f23]/70 backdrop-blur-2xl border border-white/10 rounded-3xl 
                    shadow-[0_20px_60px_-10px_rgba(0,0,0,0.8)] overflow-hidden">

            <!-- Header -->
            <div class="p-10 border-b border-white/10 bg-gradient-to-r from-[#2a2a2d] to-[#1f1f23]">
                <h1 class="text-4xl font-light text-white tracking-wide drop-shadow-md mb-4">
                    {{ $message->subject }}
                </h1>

                <div class="flex flex-col md:flex-row md:justify-between md:items-center text-white/60 text-sm">
                    <div>
                        <span class="font-medium text-white">De :</span> {{ $message->sender->name }}
                        <span class="mx-2 opacity-60">•</span>
                        <span class="font-medium text-white">À :</span> {{ $message->receiver->name }}
                    </div>

                    <div class="mt-3 md:mt-0 italic text-white/50">
                        {{ $message->created_at->diffForHumans() }}
                    </div>
                </div>
            </div>

            <!-- Contenu -->
            <div class="p-10 text-white/90 text-lg leading-relaxed">
                
                <p class="whitespace-pre-line font-light">
                    {{ $message->content }}
                </p>

                <!-- Pièce jointe -->
                @if($message->attachment)
                <div class="mt-8 p-5 bg-white/5 border border-white/10 rounded-2xl flex items-center gap-4">
                    <div class="text-[#ff7a1a] text-2xl">📎</div>

                    <div>
                        <div class="text-white font-medium mb-1">Pièce jointe :</div>
                        <a href="{{ Storage::url($message->attachment) }}"
                           download="{{ $message->original_filename }}"
                           class="text-[#ff7a1a] hover:underline font-light">
                            Télécharger {{ $message->original_filename }}
                        </a>
                    </div>
                </div>
                @endif

                <!-- Boutons -->
                <div class="mt-10 flex gap-4">

                    <!-- Supprimer -->
                    <form method="POST" action="{{ route('messages.destroy', $message->id) }}"
                          onsubmit="return confirm('Supprimer ce message ?');">
                        @csrf
                        @method('DELETE')

                        <button class="px-6 py-3 rounded-xl bg-red-600 hover:bg-red-700 text-white 
                                       shadow-lg shadow-red-900/40 transition duration-300">
                            🗑️ Supprimer
                        </button>
                    </form>

                    <!-- Retour -->
                    <a href="{{ route('messages.index') }}"
                       class="px-6 py-3 rounded-xl bg-white/10 hover:bg-white/20 
                              border border-white/10 text-white shadow-lg transition duration-300">
                        🔙 Retour
                    </a>

                </div>

            </div>
        </div>
    </div>
</div>

@endsection
