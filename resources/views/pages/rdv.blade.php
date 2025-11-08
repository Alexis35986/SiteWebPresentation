@extends('layouts.app')

@section('title', 'Prendre rendez-vous')

@section('content')
@php
use Carbon\Carbon;
setlocale(LC_TIME, 'fr_FR.UTF-8');
$today = Carbon::now();

$rdvPris = \App\Models\Rendezvous::where('date', '>=', $today->format('Y-m-d'))
            ->get()
            ->groupBy('date');
@endphp

<div class="min-h-screen bg-gray-50 flex flex-col items-center justify-center p-6">
    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-lg">
        <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Prendre un rendez-vous</h2>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('rdv.store') }}">
            @csrf

            <!-- 📅 Date -->
            <div class="mb-4">
                <label for="date" class="block text-gray-700 font-medium mb-2">Date :</label>
                <input type="date" id="date" name="date"
                       value="{{ old('date') }}"
                       min="{{ $today->format('Y-m-d') }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                @error('date')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- ⏰ Heure -->
            <div class="mb-4">
                <label for="heure" class="block text-gray-700 font-medium mb-2">Heure :</label>
                <select id="heure" name="heure"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Choisissez une heure --</option>
                    @for($h = 9; $h <= 17; $h++)
                        @php
                            $heureVal = sprintf("%02d:00", $h);
                            $disabled = '';
                            if(old('date') && isset($rdvPris[old('date')])) {
                                foreach($rdvPris[old('date')] as $rdv) {
                                    if($rdv->heure === $heureVal) {
                                        $disabled = 'disabled';
                                        break;
                                    }
                                }
                            }

                            // Rendre les créneaux passés et l'heure actuelle indisponible
                            if (old('date') && old('date') === $today->format('Y-m-d')) {
                                $currentHour = $today->format('H');
                                if ($h < $currentHour || ($h == $currentHour && Carbon::now()->minute > 0)) {
                                    $disabled = 'disabled';
                                }
                            }
                        @endphp
                        <option value="{{ $heureVal }}" {{ old('heure') == $heureVal ? 'selected' : '' }} {{ $disabled }} >
                            {{ $heureVal }} {{ $disabled ? '(Indisponible)' : '' }}
                        </option>
                    @endfor
                </select>
                @error('heure')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- 📝 Motif -->
            <div class="mb-4">
                <label for="motif" class="block text-gray-700 font-medium mb-2">Motif :</label>
                <textarea id="motif" name="motif" rows="4"
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">{{ old('motif') }}</textarea>
                @error('motif')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition">
                Enregistrer le rendez-vous
            </button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dateInput = document.getElementById('date');
    const selectHeure = document.getElementById('heure');

    // Limite aux jours ouvrés
    dateInput.addEventListener('input', function() {
        const day = new Date(this.value).getDay();
        if (day === 0 || day === 6) {
            alert('Veuillez choisir un jour ouvré (lundi à vendredi)');
            this.value = '';
            return;
        }

        // Actualiser les heures disponibles
        const heures = @json($rdvPris->mapWithKeys(fn($group, $date) => [$date => $group->pluck('heure')->toArray()])); 

        Array.from(selectHeure.options).forEach(opt => {
            if (heures[this.value] && heures[this.value].includes(opt.value)) {
                opt.disabled = true;
                opt.text = opt.value + ' (Indisponible)';
            } else {
                opt.disabled = false;
                opt.text = opt.value;
            }

            // Rendre les créneaux passés et l'heure actuelle indisponible
            const now = new Date();
            const selectedDate = new Date(this.value);
            const selectedHour = parseInt(opt.value.split(':')[0], 10);

            if (selectedDate.toDateString() === now.toDateString() && (selectedHour < now.getHours() || (selectedHour === now.getHours() && now.getMinutes() > 0))) {
                opt.disabled = true;
                opt.text = opt.value + ' (Indisponible)';
            }
        });
    });
});
</script>
@endsection
