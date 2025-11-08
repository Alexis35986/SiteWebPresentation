@extends('layouts.app')

@section('title', 'Nouveau message')

@section('content')
<div class="max-w-lg mx-auto py-10 bg-white rounded-2xl shadow-lg p-8">
    <h2 class="text-2xl font-bold mb-6 text-gray-800 text-center">✉️ Envoyer un message</h2>

    <form method="POST" action="{{ route('messages.store') }}" enctype="multipart/form-data">
    @csrf

    <!-- Destinataire -->
    <div class="mb-4">
        <label class="block text-gray-700 mb-2">Destinataire :</label>
        <select name="receiver_id" class="w-full border border-gray-300 rounded-lg px-4 py-2" required>
            @foreach($users as $user)
                <option value="{{ $user->id }}">
                    {{ $user->firstname }} {{ $user->name }} @if($user->role === 'super')(Super)@endif
                </option>
            @endforeach
        </select>
        @error('receiver_id') 
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p> 
        @enderror
    </div>

    <!-- Objet -->
    <div class="mb-4">
        <label class="block text-gray-700 mb-2">Objet :</label>
        <input type="text" name="subject" value="{{ old('subject') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2" required>
        @error('subject') 
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p> 
        @enderror
    </div>

    <!-- Contenu du message -->
    <div class="mb-4">
        <label class="block text-gray-700 mb-2">Message :</label>
        <textarea name="content" rows="5" class="w-full border border-gray-300 rounded-lg px-4 py-2" required>{{ old('content') }}</textarea>
        @error('content') 
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p> 
        @enderror
    </div>

    <!-- Pièce jointe -->
    <div class="mb-4">
        <label class="block text-gray-700 mb-2">Pièce jointe :</label>
        <input type="file" name="attachment" class="w-full border border-gray-300 rounded-lg px-4 py-2">
        @error('attachment') 
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p> 
        @enderror
    </div>

    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-lg">
        Envoyer
    </button>
</form>
</div>
@endsection
