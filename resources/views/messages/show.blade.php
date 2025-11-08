@extends('layouts.app')

@section('title', $message->subject)

@section('content')
<div class="max-w-4xl mx-auto py-12 px-4">
    <div class="bg-white shadow-xl rounded-3xl overflow-hidden">
        <!-- Header du message -->
        <div class="bg-gradient-to-r from-indigo-600 to-blue-500 p-8 text-white">
            <h1 class="text-3xl font-bold mb-2 truncate">{{ $message->subject }}</h1>
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center">
                <div class="text-sm sm:text-base">
                    <span class="font-semibold">De :</span> {{ $message->sender->name }}
                    <span class="mx-2">|</span>
                    <span class="font-semibold">À :</span> {{ $message->receiver->name }}
                </div>
                <div class="mt-2 sm:mt-0 text-gray-200 text-sm">
                    {{ $message->created_at->diffForHumans() }}
                </div>
            </div>
        </div>

        <!-- Contenu du message -->
        <div class="p-8">
            <p class="text-gray-700 text-lg leading-relaxed whitespace-pre-line">
                {{ $message->content }}
            </p>

            <!-- Affichage de la pièce jointe -->
            @if($message->attachment)
                <div class="mt-4">
                    <span class="font-semibold text-gray-800">Pièce jointe :</span>
                    <!-- Lien de téléchargement avec le nom original -->
                    <a href="{{ Storage::url($message->attachment) }}" 
                       class="text-indigo-600 hover:underline" 
                       download="{{ $message->original_filename }}">
                        Télécharger {{ $message->original_filename }}
                    </a>
                </div>
            @endif

            <!-- Actions -->
            <div class="mt-6 flex space-x-3">
                <form method="POST" action="{{ route('messages.destroy', $message->id) }}"
                      onsubmit="return confirm('Supprimer ce message ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded-xl shadow-md transition duration-300">
                        🗑️ Supprimer
                    </button>
                </form>

                <a href="{{ route('messages.index') }} "
                   class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2 rounded-xl shadow-md transition duration-300">
                    🔙 Retour aux messages
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
