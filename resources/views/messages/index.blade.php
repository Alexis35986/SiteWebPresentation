@extends('layouts.app')

@section('title', 'Messagerie')

@section('content')

<!-- Anti-cache -->
<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
<meta http-equiv="Pragma" content="no-cache" />
<meta http-equiv="Expires" content="0" />

<script>
    window.addEventListener("pageshow", function(event) {
        if (event.persisted) window.location.reload();
    });
</script>

<div class="min-h-screen pt-32 pb-20 px-6 relative flex justify-center overflow-hidden">

    <!-- Fond dégradé sombre -->
    <div class="absolute inset-0 bg-gradient-to-br from-[#1a1a1d] via-[#111113] to-black opacity-90"></div>

    <!-- Halo gauche -->
    <div class="absolute -left-28 top-1/4 w-[420px] h-[420px] bg-[#ff7a1a]/25 blur-[150px] rounded-full"></div>

    <!-- Halo droit -->
    <div class="absolute -right-24 bottom-20 w-[350px] h-[350px] bg-indigo-500/25 blur-[150px] rounded-full"></div>

    <div class="relative w-full max-w-6xl">

        <h2 class="text-center text-5xl font-light text-white tracking-wide drop-shadow-sm mb-14">
            📩 <span class="text-[#ff7a1a]">Messagerie</span>
        </h2>

        <!-- Bouton créer nouveau message -->
        <div class="text-right mb-10">
            <a href="{{ route('messages.create') }}" 
               class="bg-[#ff7a1a] hover:bg-[#e96c10] text-white px-6 py-3 rounded-xl
                      shadow-lg shadow-black/40 transition-all duration-300 font-semibold">
                ➕ Nouveau message
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

            <!-- Messages reçus -->
            <div class="bg-[#1f1f23]/70 backdrop-blur-xl border border-white/10 rounded-3xl p-8 
                        shadow-[0_15px_50px_-15px_rgba(0,0,0,0.7)]">

                <h3 class="text-2xl font-light text-white mb-6 tracking-wide">
                    📥 Messages reçus
                </h3>

                @forelse($received as $msg)
                    @if(!in_array(session('user')->id, json_decode($msg->deleted_by_user_id, true) ?? []))

                        <div class="border-b border-white/10 py-4">
                            <a href="{{ route('messages.show', $msg->id) }}"
                               class="block text-white hover:text-[#ff7a1a] transition font-medium">

                                {{ $msg->subject }}

                                <span class="text-sm text-gray-400 ml-1">
                                    — de {{ $msg->sender->name }}
                                </span>

                                @if(!$msg->is_read)
                                    <span class="ml-2 text-xs bg-indigo-500/20 text-indigo-300 px-2 py-1 
                                                 rounded-lg border border-indigo-500/30">
                                        Non lu
                                    </span>
                                @endif
                            </a>
                        </div>

                    @endif

                @empty
                    <p class="text-gray-400">Aucun message reçu.</p>
                @endforelse

            </div>

            <!-- Messages envoyés -->
            <div class="bg-[#1f1f23]/70 backdrop-blur-xl border border-white/10 rounded-3xl p-8 
                        shadow-[0_15px_50px_-15px_rgba(0,0,0,0.7)]">

                <h3 class="text-2xl font-light text-white mb-6 tracking-wide">
                    📤 Messages envoyés
                </h3>

                @forelse($sent as $msg)
                    @if(!in_array(session('user')->id, json_decode($msg->deleted_by_user_id, true) ?? []))

                        <div class="border-b border-white/10 py-4">
                            <a href="{{ route('messages.show', $msg->id) }}"
                               class="block text-white hover:text-[#ff7a1a] transition font-medium">
                                {{ $msg->subject }}
                                <span class="text-sm text-gray-400 ml-1">
                                    — à {{ $msg->receiver->name }}
                                </span>
                            </a>
                        </div>

                    @endif

                @empty
                    <p class="text-gray-400">Aucun message envoyé.</p>
                @endforelse

            </div>

        </div>
    </div>
</div>

@endsection
