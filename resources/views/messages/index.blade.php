@extends('layouts.app')

@section('title', 'Messagerie interne')

@section('content')

<!-- Forcer le navigateur à ne pas utiliser le cache -->
<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
<meta http-equiv="Pragma" content="no-cache" />
<meta http-equiv="Expires" content="0" />

<script>
    // Si la page est restaurée depuis le cache (back/forward), reload automatique
    window.addEventListener("pageshow", function(event) {
        if (event.persisted) {
            window.location.reload();
        }
    });
</script>

<div class="max-w-5xl mx-auto py-10">
    <h2 class="text-3xl font-bold mb-6 text-gray-800 text-center">📩 Messagerie interne</h2>

    <div class="text-right mb-6">
        <a href="{{ route('messages.create') }}" 
           class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">
           Nouveau message
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Messages reçus -->
        <div class="bg-white p-6 rounded-xl shadow">
            <h3 class="text-xl font-semibold mb-4 text-gray-700">Messages reçus</h3>
            @forelse($received as $msg)
                <!-- Vérification que le message n'a pas été supprimé par l'utilisateur -->
                @if(!in_array(session('user')->id, json_decode($msg->deleted_by_user_id, true) ?? []))
                    <div class="border-b py-3">
                        <a href="{{ route('messages.show', $msg->id) }}" 
                           class="block text-gray-800 hover:text-indigo-600 font-medium">
                            {{ $msg->subject }} 
                            <span class="text-sm text-gray-500">de {{ $msg->sender->name }}</span>
                            @if(!$msg->is_read)
                                <span class="ml-2 text-xs bg-indigo-100 text-indigo-600 px-2 py-1 rounded">Non lu</span>
                            @endif
                        </a>
                    </div>
                @endif
            @empty
                <p class="text-gray-500">Aucun message reçu.</p>
            @endforelse
        </div>

        <!-- Messages envoyés -->
        <div class="bg-white p-6 rounded-xl shadow">
            <h3 class="text-xl font-semibold mb-4 text-gray-700">Messages envoyés</h3>
            @forelse($sent as $msg)
                <!-- Vérification que le message n'a pas été supprimé par l'utilisateur -->
                @if(!in_array(session('user')->id, json_decode($msg->deleted_by_user_id, true) ?? []))
                    <div class="border-b py-3">
                        <a href="{{ route('messages.show', $msg->id) }}" 
                           class="block text-gray-800 hover:text-indigo-600 font-medium">
                            {{ $msg->subject }} 
                            <span class="text-sm text-gray-500">à {{ $msg->receiver->name }}</span>
                        </a>
                    </div>
                @endif
            @empty
                <p class="text-gray-500">Aucun message envoyé.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
