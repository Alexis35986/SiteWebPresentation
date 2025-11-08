@extends('layouts.app')

@section('title', 'Vos rendez-vous')

@section('content')
@php
use Carbon\Carbon;
setlocale(LC_TIME, 'fr_FR.UTF-8');
@endphp

<div class="min-h-screen bg-gradient-to-b from-gray-50 to-gray-100 flex flex-col items-center py-12 px-4">
    <div class="w-full max-w-6xl bg-white rounded-3xl shadow-2xl p-8 border border-gray-100">
        <h2 class="text-4xl font-extrabold mb-8 text-gray-800 text-center tracking-tight">
            🗓️ Vos rendez-vous
        </h2>

        @if(session('success'))
            <div class="bg-green-100 border border-green-300 text-green-800 p-4 rounded-lg mb-6 text-center font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-300 text-red-800 p-4 rounded-lg mb-6 text-center font-semibold">
                {{ session('error') }}
            </div>
        @endif

        @if($rendezvous->count() > 0)
            <div class="overflow-x-auto rounded-xl shadow">
                <table class="min-w-full bg-white border border-gray-200 rounded-xl">
                    <thead class="bg-indigo-600 text-white uppercase text-sm">
                        <tr>
                            <th class="px-6 py-3 text-left font-medium">Date</th>
                            <th class="px-6 py-3 text-left font-medium">Heure</th>
                            <th class="px-6 py-3 text-left font-medium">Motif</th>
                            <th class="px-6 py-3 text-center font-medium">Modifier</th>
                            <th class="px-6 py-3 text-center font-medium">Annuler</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($rendezvous as $rdv)
                            @php
                                $rdvDate = Carbon::parse($rdv->date);
                                $rdvHeure = Carbon::parse($rdv->heure);
                                if($rdvDate->isPast() && $rdvHeure->isPast()) continue;

                                $dateFormatted = $rdvDate->translatedFormat('l d F Y');
                                $heureFormatted = $rdvHeure->format('H:i');
                            @endphp

                            <tr class="hover:bg-gray-50 transition duration-200 ease-in-out">
                                <td class="px-6 py-4 text-gray-800 font-medium whitespace-nowrap">{{ ucfirst($dateFormatted) }}</td>
                                <td class="px-6 py-4 text-gray-700">{{ $heureFormatted }}</td>
                                <td class="px-6 py-4 text-gray-600 italic">{{ $rdv->motif }}</td>

                                <!-- Reprogrammer -->
                                <td class="px-6 py-4 text-center">
                                    <button type="button"
                                            onclick="openReplanModal({{ $rdv->id }}, '{{ $rdvDate->format('Y-m-d') }}', '{{ $rdvHeure->format('H:i') }}')"
                                            class="flex items-center justify-center mx-auto bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow transition transform hover:scale-105">
                                        ✏️ Modifier
                                    </button>
                                </td>

                                <!-- Annuler -->
                                <td class="px-6 py-4 text-center">
                                    <form action="{{ route('rdv.annuler', $rdv->id) }}" method="POST"
                                          onsubmit="return confirm('Êtes-vous sûr de vouloir annuler ce rendez-vous ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="flex items-center justify-center mx-auto bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg shadow transition transform hover:scale-105">
                                            ❌ Annuler
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-center text-gray-500 mt-6 text-lg">Vous n'avez aucun rendez-vous pour le moment.</p>
        @endif
    </div>
</div>

<!-- 🟣 Fenêtre modale pour reprogrammer -->
<div id="replanModal" class="fixed inset-0 bg-black bg-opacity-40 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-8 relative animate-fade-in">
        <h3 class="text-2xl font-bold text-gray-800 mb-4 text-center">Reprogrammer le rendez-vous</h3>

        <form id="replanForm" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="new_date" class="block text-gray-700 mb-1 font-medium">Nouvelle date :</label>
                <input type="date" id="new_date" name="date" required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                       onchange="loadAvailableTimes(this.value)">
            </div>

            <div class="mb-4">
                <label for="new_time" class="block text-gray-700 mb-1 font-medium">Nouvelle heure :</label>
                <select id="new_time" name="heure" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">-- Choisissez une heure --</option>
                </select>
            </div>

            <div class="flex justify-between mt-6">
                <button type="button"
                        onclick="closeReplanModal()"
                        class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg">
                    Annuler
                </button>
                <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg font-semibold">
                    ✅ Confirmer
                </button>
            </div>
        </form>

        <button onclick="closeReplanModal()" class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 text-lg">
            ✖
        </button>
    </div>
</div>

<!-- 🎬 Scripts -->
<script>
function openReplanModal(id, currentDate, currentTime) {
    const modal = document.getElementById('replanModal');
    const form = document.getElementById('replanForm');
    document.getElementById('new_date').value = currentDate;
    form.action = `/rendezvous/${id}/reprogrammer`;
    loadAvailableTimes(currentDate, currentTime);
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeReplanModal() {
    document.getElementById('replanModal').classList.add('hidden');
}

function loadAvailableTimes(selectedDate, currentTime = null) {
    const select = document.getElementById('new_time');
    select.innerHTML = '<option value="">-- Choisissez une heure --</option>';

    const heures = [...Array(9).keys()].map(h => h + 9); // 9h à 17h

    // Récupérer l'ID du rendez-vous à exclure lors de la reprogrammation
    const excludeId = document.getElementById('replanForm').action.match(/\/(\d+)\/reprogrammer$/)[1];

    fetch(`/rendezvous/disponibilites?date=${selectedDate}&exclude_id=${excludeId}`)
        .then(res => res.json())
        .then(disponibles => {
            heures.forEach(h => {
                const heure = `${String(h).padStart(2,'0')}:00`;
                const option = document.createElement('option');
                option.value = heure;
                option.textContent = heure;

                // Si le créneau est déjà réservé et n'est pas l'heure actuelle, on le marque comme indisponible
                if (disponibles.includes(heure) && heure !== currentTime) {
                    option.disabled = true;
                    option.textContent += ' (Indisponible)';
                    option.classList.add('text-gray-400');
                }

                // Si c'est l'heure actuelle, on la sélectionne
                if (currentTime === heure) option.selected = true;

                select.appendChild(option);
            });
        });
}

</script>

<style>
@keyframes fade-in {
    from { opacity: 0; transform: translateY(-10px);}
    to { opacity: 1; transform: translateY(0);}
}
.animate-fade-in { animation: fade-in 0.3s ease-out; }
</style>
@endsection
