@extends('layouts.app')

@section('title', 'Nouveau message')

@section('content')

<div class="min-h-screen pt-32 pb-20 px-6 relative flex justify-center overflow-hidden">

    <!-- Fond sombre -->
    <div class="absolute inset-0 bg-gradient-to-br from-[#1a1a1d] via-[#111113] to-black opacity-90"></div>

    <!-- Halo gauche -->
    <div class="absolute -left-20 top-1/3 w-[380px] h-[380px] bg-[#ff7a1a]/25 blur-[140px] rounded-full"></div>

    <!-- Halo droit -->
    <div class="absolute -right-24 bottom-32 w-[320px] h-[320px] bg-indigo-500/25 blur-[150px] rounded-full"></div>

    <div class="relative w-full max-w-2xl">

        <div class="bg-[#1f1f23]/70 backdrop-blur-2xl border border-white/10 rounded-3xl 
                    p-10 shadow-[0_20px_60px_-10px_rgba(0,0,0,0.8)]">

            <h2 class="text-center text-4xl font-light text-white tracking-wide mb-10">
                ✉️ <span class="text-[#ff7a1a]">Nouveau</span> message
            </h2>

            <form method="POST" action="{{ route('messages.store') }}" enctype="multipart/form-data">
                @csrf

                <!-- Destinataire -->
                <div class="mb-6">
                    <label class="block text-white mb-2 font-light">Destinataire :</label>
                    <select name="receiver_id"
        class="w-full bg-white/5 border border-white/10 text-white rounded-xl px-4 py-3 backdrop-blur-md"
        required>

    @if(session('user')->role === 'super')
        <option value="all" class="text-black">📢 Envoyer à tous les utilisateurs</option>
    @endif

    @foreach($users as $user)
        <option value="{{ $user->id }}" class="text-black">
            {{ $user->firstname }} {{ $user->name }}
        </option>
    @endforeach

</select>

                    @error('receiver_id')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Objet -->
                <div class="mb-6">
                    <label class="block text-white mb-2 font-light">Objet :</label>
                    <input type="text" name="subject" value="{{ old('subject') }}"
                           class="w-full bg-white/5 border border-white/10 text-white rounded-xl px-4 py-3
                                  backdrop-blur-md" required>
                    @error('subject')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Message -->
                <div class="mb-6">
                    <label class="block text-white mb-2 font-light">Message :</label>
                    <textarea name="content" rows="5"
                              class="w-full bg-white/5 border border-white/10 text-white rounded-xl px-4 py-3
                                     backdrop-blur-md" required>{{ old('content') }}</textarea>
                    @error('content')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Pièce jointe -->
                <div class="mb-6">
                    <label class="block text-white mb-2 font-light">Pièce jointe :</label>
                    <input type="file" name="attachment"
                           class="w-full bg-white/5 border border-white/10 text-white rounded-xl px-4 py-3
                                  backdrop-blur-md">
                    @error('attachment')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Envoyer -->
                <button type="submit"
                        class="w-full bg-[#ff7a1a] hover:bg-[#e96c10] text-white py-3 rounded-xl
                               shadow-lg shadow-black/40 transition-all duration-300 font-semibold">
                    Envoyer
                </button>

            </form>

        </div>
    </div>

</div>

@endsection
