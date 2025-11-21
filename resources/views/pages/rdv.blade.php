@extends('layouts.app')

@section('title', 'Prendre rendez-vous')

@section('content')
@php
use Carbon\Carbon;
setlocale(LC_TIME, 'fr_FR.UTF-8');
$today = Carbon::now();

$rdvPris = \App\Models\Rendezvous::get()->groupBy('date');

@endphp

<div class="min-h-screen flex items-center justify-center bg-[#121214] pt-32 pb-16 px-4 relative overflow-hidden">

    <!-- Dégradé sombre -->
    <div class="absolute inset-0 bg-gradient-to-br from-[#1f1f22] via-[#171719] to-black opacity-70"></div>

    <!-- Halo gauche -->
    <div class="absolute -left-32 top-1/3 w-96 h-96 bg-[#ff7a1a]/20 blur-[140px] rounded-full"></div>

    <!-- Halo droit -->
    <div class="absolute -right-24 bottom-20 w-80 h-80 bg-indigo-500/20 blur-[120px] rounded-full"></div>

    <!-- Conteneur principal -->
    <div class="relative bg-[#1e1e21]/80 backdrop-blur-xl border border-white/5 rounded-3xl 
                shadow-[0_20px_60px_-15px_rgba(0,0,0,0.7)]
                max-w-lg w-full p-10">

        <h2 class="text-center text-4xl font-light text-white tracking-wide mb-10">
            <span class="text-[#ff7a1a]">Prendre</span> un rendez-vous
        </h2>

        {{-- Messages --}}
        @if(session('success'))
            <div class="mb-4 px-4 py-3 rounded-xl bg-green-600/20 border border-green-600/40 text-green-300 text-center">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 px-4 py-3 rounded-xl bg-red-600/20 border border-red-600/40 text-red-300 text-center">
                {{ session('error') }}
            </div>
        @endif

        <!-- FORMULAIRE -->
        <form method="POST" action="{{ route('rdv.store') }}" id="rdvForm" class="space-y-6">
            @csrf

            <!-- Date -->
            <div>
                <label for="date" class="text-gray-300 text-sm">Date</label>
                <input type="date" id="date" name="date"
                    value="{{ old('date') }}"
                    min="{{ $today->format('Y-m-d') }}"
                    class="mt-1 w-full bg-[#2a2a2e] text-white border border-white/10 rounded-xl px-4 py-3 
                           focus:ring-2 focus:ring-[#ff7a1a] outline-none transition">
                @error('date')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Heure -->
            <div>
                <label for="heure" class="text-gray-300 text-sm">Heure</label>
                <select id="heure" name="heure"
    class="mt-1 w-full bg-[#2a2a2e] text-white border border-white/10 rounded-xl px-4 py-3 
           focus:ring-2 focus:ring-[#ff7a1a] outline-none transition">

    <option value="">-- Choisissez une heure --</option>

    @for($h = 9; $h <= 17; $h++)
        @php $heureVal = sprintf("%02d:00", $h); @endphp

        <option value="{{ $heureVal }}" {{ old('heure') == $heureVal ? 'selected' : '' }}>
            {{ $heureVal }}
        </option>
    @endfor

</select>

                @error('heure')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Motif -->
            <div>
                <label for="motif" class="text-gray-300 text-sm">Motif</label>
                <textarea id="motif" name="motif" rows="4"
                    class="mt-1 w-full bg-[#2a2a2e] text-white border border-white/10 rounded-xl px-4 py-3 
                           focus:ring-2 focus:ring-[#ff7a1a] outline-none transition">{{ old('motif') }}</textarea>
                @error('motif')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Bouton -->
            <button type="submit" id="submitBtn"
                class="w-full bg-[#ff7a1a] hover:bg-[#e56a0f] text-white font-semibold py-3 rounded-xl 
                       shadow-lg shadow-black/30 transition flex justify-center items-center gap-2">

                <span id="btnText">Enregistrer le rendez-vous</span>

                <svg id="spinner" class="animate-spin hidden h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                </svg>
            </button>
        </form>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

    const dateInput = document.getElementById('date');
    const selectHeure = document.getElementById('heure');
    const form = document.getElementById('rdvForm');
    const submitBtn = document.getElementById('submitBtn');
    const spinner = document.getElementById('spinner');
    const btnText = document.getElementById('btnText');

    function loadDisponibilites() {
        const date = dateInput.value;
        if (!date) return;

        fetch(`/ajax/disponibilites?date=${date}`)
            .then(res => res.json())
            .then(heuresPrises => {

                // Réinitialisation
                Array.from(selectHeure.options).forEach(opt => {
                    if (opt.value === "") return;
                    opt.disabled = false;
                    opt.textContent = opt.value;
                });

                const now = new Date();
                const selectedDate = new Date(date);

                Array.from(selectHeure.options).forEach(opt => {
                    if (opt.value === "") return;

                    const hour = parseInt(opt.value.split(':')[0]);
                    let disabled = false;

                    // Créneau déjà pris dans la BDD ?
                    if (heuresPrises.includes(opt.value)) {
                        disabled = true;
                    }

                    // Heure passée aujourd'hui ?
                    if (selectedDate.toDateString() === now.toDateString() &&
                        hour <= now.getHours()) {
                        disabled = true;
                    }

                    opt.disabled = disabled;
                    if (disabled) {
                        opt.textContent = opt.value + " (Indisponible)";
                    }
                });
            });
    }

    dateInput.addEventListener('change', loadDisponibilites);

    // Si retour arrière ou validation échouée
    if (dateInput.value) {
        loadDisponibilites();
    }

    // Empêche double soumission
    form.addEventListener('submit', function() {
        submitBtn.disabled = true;
        btnText.textContent = 'Enregistrement...';
        spinner.classList.remove('hidden');
    });

});
</script>




@endsection
