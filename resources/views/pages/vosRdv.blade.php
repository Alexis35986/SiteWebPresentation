@extends('layouts.app')

@section('title', 'Vos rendez-vous')

@section('content')
@php
use Carbon\Carbon;
setlocale(LC_TIME, 'fr_FR.UTF-8');
@endphp

<div class="min-h-screen flex items-center justify-center bg-[#121214] pt-32 pb-16 px-4 relative overflow-hidden">

    <!-- Dégradé sombre -->
    <div class="absolute inset-0 bg-gradient-to-br from-[#1f1f22] via-[#171719] to-black opacity-70"></div>

    <!-- Halo gauche -->
    <div class="absolute -left-32 top-1/3 w-96 h-96 bg-[#ff7a1a]/20 blur-[140px] rounded-full"></div>

    <!-- Halo droit -->
    <div class="absolute -right-24 bottom-20 w-80 h-80 bg-indigo-500/20 blur-[120px] rounded-full"></div>

    <!-- Conteneur -->
    <div class="relative bg-[#1e1e21]/80 backdrop-blur-xl border border-white/5 rounded-3xl 
                shadow-[0_20px_60px_-15px_rgba(0,0,0,0.7)]
                max-w-6xl w-full p-12">

        <h2 class="text-center text-5xl font-light text-white tracking-wide mb-12">
            <span class="text-[#ff7a1a]">Vos</span> rendez-vous
        </h2>

        {{-- Messages --}}
        @if(session('success'))
            <div class="mb-6 px-4 py-3 rounded-xl bg-green-600/20 border border-green-600/40 text-green-300 text-center">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 px-4 py-3 rounded-xl bg-red-600/20 border border-red-600/40 text-red-300 text-center">
                {{ session('error') }}
            </div>
        @endif

        @if($rendezvous->count() > 0)

            <!-- TABLEAU -->
            <div class="overflow-x-auto rounded-2xl shadow-2xl border border-white/10">
                <table class="min-w-full bg-[#161618]/70 text-gray-200">

                    <thead class="bg-gradient-to-r from-[#ff7a1a] to-indigo-600 text-white text-sm uppercase tracking-wide">
                        <tr>
                            <th class="px-6 py-4 text-left">Date</th>
                            <th class="px-6 py-4 text-left">Heure</th>
                            <th class="px-6 py-4 text-left">Motif</th>
                            <th class="px-6 py-4 text-center">Modifier</th>
                            <th class="px-6 py-4 text-center">Annuler</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-white/10">
                        @foreach($rendezvous as $rdv)
                            @php
                                $rdvDate = Carbon::parse($rdv->date);
                                $rdvHeure = Carbon::parse($rdv->heure);
                                if($rdvDate->isPast() && $rdvHeure->isPast()) continue;

                                $dateFormatted = ucfirst($rdvDate->translatedFormat('l d F Y'));
                                $heureFormatted = $rdvHeure->format('H:i');
                            @endphp

                            <tr class="transition hover:bg-white/5">
                                <td class="px-6 py-4 font-medium">{{ $dateFormatted }}</td>
                                <td class="px-6 py-4">{{ $heureFormatted }}</td>
                                <td class="px-6 py-4 italic text-gray-400">{{ $rdv->motif }}</td>

                                <td class="px-6 py-4 text-center">
                                    <button onclick="openReplanModal({{ $rdv->id }}, '{{ $rdvDate->format('Y-m-d') }}', '{{ $rdvHeure->format('H:i') }}')"
                                        class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white
                                               transition transform hover:scale-105 shadow">
                                        Modifier
                                    </button>
                                </td>

                                <td class="px-6 py-4 text-center">
                                    <form action="{{ route('rdv.annuler', $rdv->id) }}" method="POST"
                                          onsubmit="return confirm('Voulez-vous vraiment annuler ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white
                                                       transition transform hover:scale-105 shadow">
                                            Annuler
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        @endforeach
                    </tbody>

                </table>
            </div>

        @else
            <p class="text-center text-gray-300 mt-6 text-lg">
                Vous n'avez aucun rendez-vous pour le moment.
            </p>
        @endif

    </div>
</div>

<!-- MODALE -->
<div id="replanModal"
     class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden items-center justify-center z-[999]">

    <div class="bg-[#1e1e21]/90 backdrop-blur-xl border border-white/10 rounded-3xl shadow-2xl 
                w-full max-w-md p-8 relative animate-[fadeIn_.35s_ease]">

        <h3 class="text-3xl font-light text-white text-center mb-6">
            Reprogrammer
        </h3>

        <form id="replanForm" method="POST">
            @csrf
            @method('PUT')

            <label class="block mb-5">
                <span class="text-gray-300 text-sm">Nouvelle date :</span>
                <input type="date" id="new_date" name="date" required
                       class="mt-1 w-full bg-[#2a2a2e] text-white border border-white/10 rounded-xl px-4 py-3 
                              focus:ring-2 focus:ring-[#ff7a1a]">
            </label>

            <label class="block mb-5">
                <span class="text-gray-300 text-sm">Nouvelle heure :</span>
                <select id="new_time" name="heure" required
                        class="mt-1 w-full bg-[#2a2a2e] text-white border border-white/10 rounded-xl px-4 py-3 
                               focus:ring-2 focus:ring-[#ff7a1a]">
                    <option value="">-- Choisissez une heure --</option>
                </select>
            </label>

            <div class="flex justify-between mt-8">
                <button type="button" onclick="closeReplanModal()"
                        class="px-4 py-2 rounded-xl bg-gray-600 hover:bg-gray-700 text-white transition">
                    Annuler
                </button>

                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-[#ff7a1a] hover:bg-[#e56a0f] text-white font-semibold transition">
                    Confirmer
                </button>
            </div>
        </form>

        <button onclick="closeReplanModal()"
                class="absolute top-3 right-3 text-gray-400 hover:text-white text-xl">
            ✖
        </button>

    </div>
</div>

<style>
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px) scale(0.97); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}
</style>

<script>
function openReplanModal(id, date, time) {
    const modal = document.getElementById('replanModal');
    const form = document.getElementById('replanForm');

    document.getElementById('new_date').value = date;
    form.action = `/rendezvous/${id}/reprogrammer`;

    loadAvailableTimes(date, time);

    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeReplanModal() {
    document.getElementById('replanModal').classList.add('hidden');
}

function loadAvailableTimes(selectedDate, currentTime = null) {
    const select = document.getElementById('new_time');
    select.innerHTML = '<option value="">-- Choisissez une heure --</option>';

    const heures = [...Array(9).keys()].map(h => h + 9);

    const excludeId = document.getElementById('replanForm').action.match(/\/(\d+)\/reprogrammer$/)[1];

    fetch(`/rendezvous/disponibilites?date=${selectedDate}&exclude_id=${excludeId}`)
        .then(res => res.json())
        .then(disponibles => {
            heures.forEach(h => {
                const heure = `${String(h).padStart(2, '0')}:00`;
                const option = document.createElement('option');

                option.value = heure;
                option.textContent = heure;

                if (disponibles.includes(heure) && heure !== currentTime) {
                    option.disabled = true;
                    option.textContent += ' (Indisponible)';
                }

                if (currentTime === heure) option.selected = true;

                select.appendChild(option);
            });
        });
}
</script>
@endsection
