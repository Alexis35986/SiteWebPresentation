@extends('layouts.app')

@section('title', 'Avis des clients')

@section('content')
<div class="max-w-4xl mx-auto py-10">
    <h2 class="text-3xl font-bold mb-6 text-gray-800 text-center">💬 Avis des clients</h2>

    <div class="text-right mb-6">
        <a href="{{ route('avis.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">
            Laisser un avis
        </a>
    </div>

    @forelse($avis as $a)
        <div class="bg-white p-6 rounded-xl shadow mb-4">
            <div class="flex justify-between items-center mb-2">
                <span class="font-semibold">{{ $a->user->firstname }} {{ $a->user->name }}</span>
                <span class="text-yellow-500 font-bold">{{ $a->note }}/5 ★</span>
            </div>
            <p class="text-gray-700">{{ $a->commentaire }}</p>
            <p class="text-gray-400 text-sm mt-2">{{ $a->created_at->diffForHumans() }}</p>
        </div>
    @empty
        <p class="text-gray-500">Aucun avis pour le moment.</p>
    @endforelse
</div>
@endsection
