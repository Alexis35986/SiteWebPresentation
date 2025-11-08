@extends('layouts.app')

@section('title', 'Admin')

@section('content')
<div class="max-w-7xl mx-auto py-12 px-4">

    <h1 class="text-4xl font-bold mb-8">Administration - Super Utilisateur</h1>

    <!-- Gestion des utilisateurs -->
    <section class="mb-12">
        <h2 class="text-2xl font-semibold mb-4">Utilisateurs</h2>
        <table class="w-full table-auto border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-2 border">ID</th>
                    <th class="p-2 border">Nom</th>
                    <th class="p-2 border">Email</th>
                    <th class="p-2 border">Rôle</th>
                    <th class="p-2 border">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td class="p-2 border">{{ $user->id }}</td>
                        <td class="p-2 border">{{ $user->firstname }} {{ $user->name }}</td>
                        <td class="p-2 border">{{ $user->email }}</td>
                        <td class="p-2 border">
                            <form method="POST" action="{{ route('admin.users.updateRole', $user->id) }}">
                                @csrf
                                @method('PUT')
                                <select name="role" class="border rounded px-2 py-1">
                                    <option value="user" @if($user->role === 'user') selected @endif>User</option>
                                    <option value="super" @if($user->role === 'super') selected @endif>Super</option>
                                </select>
                                <button type="submit" class="bg-blue-500 text-white px-4 py-1 rounded ml-2">Mettre à jour</button>
                            </form>
                        </td>
                        <td class="p-2 border">
                            <form method="POST" action="{{ route('admin.users.delete', $user->id) }}"
                                  onsubmit="return confirm('Supprimer cet utilisateur ? Cette action est irréversible !');">
                                @csrf
                                <button type="submit" class="bg-red-500 text-white px-4 py-1 rounded">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>

    <!-- Gestion des RDV -->
    <section>
        <h2 class="text-2xl font-semibold mb-4">Rendez-vous</h2>
        <table class="w-full table-auto border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-2 border">Utilisateur</th>
                    <th class="p-2 border">Date</th>
                    <th class="p-2 border">Heure</th>
                    <th class="p-2 border">Statut</th>
                    <th class="p-2 border">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rdvs as $rdv)
                    <tr>
                        <td class="p-2 border">{{ $rdv->user->firstname }} {{ $rdv->user->name }}</td>

                        <!-- Date -->
                        <td class="p-2 border">
                            <form id="updateDateForm-{{ $rdv->id }}" method="POST" action="{{ route('admin.rdv.updateDate', $rdv->id) }}">
                                @csrf
                                @method('PUT')
                                <input type="date" name="date" 
                                       value="{{ \Carbon\Carbon::parse($rdv->date)->format('Y-m-d') }}" 
                                       class="border rounded px-2 py-1" required
                                       onchange="updateAdminDate({{ $rdv->id }}, this.value)">
                            </form>
                        </td>

                        <!-- Heure -->
<td class="p-2 border">
    <form id="updateHeureForm-{{ $rdv->id }}" method="POST" action="{{ route('admin.rdv.updateHeure', $rdv->id) }}">
        @csrf
        @method('PUT')
        <select name="heure" class="border rounded px-2 py-1" required
                data-date="{{ \Carbon\Carbon::parse($rdv->date)->format('Y-m-d') }}"
                onchange="updateAdminHeure({{ $rdv->id }}, this.value)">
            @for($h = 8; $h <= 18; $h++)
                @php $heure_val = str_pad($h, 2, '0', STR_PAD_LEFT) . ':00'; @endphp
                <option value="{{ $heure_val }}" @if(substr($rdv->heure,0,5) == $heure_val) selected @endif>
                    {{ $heure_val }}
                </option>
            @endfor
        </select>
    </form>
</td>


                        <td class="p-2 border">{{ $rdv->status }}</td>

                        <!-- Actions -->
                        <td class="p-2 border flex gap-2 flex-wrap">
                            @if($rdv->status === 'en attente')
                                <form method="POST" action="{{ route('admin.rdv.approve', $rdv->id) }}"
                                      onsubmit="return confirm('Approuver ce rendez-vous ?')">
                                    @csrf
                                    <button class="bg-green-500 text-white px-2 py-1 rounded">Approuver</button>
                                </form>
                                <form method="POST" action="{{ route('admin.rdv.deny', $rdv->id) }}"
                                      onsubmit="return confirm('Désapprouver ce rendez-vous ?')">
                                    @csrf
                                    <button class="bg-red-500 text-white px-2 py-1 rounded">Désapprouver</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('admin.rdv.delete', $rdv->id) }}"
                                  onsubmit="return confirm('Supprimer ce rendez-vous ?')">
                                @csrf
                                <button class="bg-red-700 text-white px-2 py-1 rounded">Supprimer RDV</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
</div>

<!-- Scripts pour rendre les heures indisponibles si déjà prises -->
<script>
/**
 * Récupère les heures déjà réservées pour une date donnée
 */
async function fetchDisponibilites(date, excludeId) {
    const response = await fetch(`/rendezvous/disponibilites?date=${date}&exclude_id=${excludeId}`);
    const data = await response.json();
    return data; // Liste des heures déjà prises (format HH:MM:SS)
}

/**
 * Désactive les heures déjà prises, week-ends et créneaux passés
 */
function disableOptions(select, taken, currentValue, selectedDate) {
    const takenHM = taken.map(h => h.slice(0, 5));
    const now = new Date();
    const dateSelected = new Date(selectedDate);

    Array.from(select.options).forEach(opt => {
        const heureOpt = opt.value;
        const hour = parseInt(heureOpt.split(':')[0], 10);
        const minute = parseInt(heureOpt.split(':')[1], 10);

        // 🔴 Si l'heure est déjà prise (et pas celle actuelle)
        if (takenHM.includes(heureOpt) && heureOpt !== currentValue) {
            opt.disabled = true;
            opt.textContent = `${heureOpt} (Indisponible)`;
            return;
        }

        // 🔴 Si on est sur la même journée → désactiver les heures passées
        if (dateSelected.toDateString() === now.toDateString()) {
            if (hour < now.getHours() || (hour === now.getHours() && minute <= now.getMinutes())) {
                opt.disabled = true;
                opt.textContent = `${heureOpt} (Indisponible)`;
                return;
            }
        }

        // ✅ Sinon, heure disponible
        opt.disabled = false;
        opt.textContent = heureOpt;
    });
}

/**
 * Lorsqu’un admin change la date d’un RDV
 */
async function updateAdminDate(rdvId, newDate) {
    const select = document.querySelector(`#updateHeureForm-${rdvId} select`);
    const currentHeure = select.value;

    // 🔒 Vérifie jour ouvré
    const day = new Date(newDate).getDay();
    if (day === 0 || day === 6) {
        alert('Veuillez choisir un jour ouvré (lundi à vendredi)');
        return;
    }

    // 🔁 Met à jour la date dans l'attribut data-date du select
    select.dataset.date = newDate;

    // 🔍 Récupère les heures déjà prises pour cette date
    const taken = await fetchDisponibilites(newDate, rdvId);

    // 🔒 Désactive les créneaux déjà réservés + heures passées
    disableOptions(select, taken, currentHeure, newDate);

    // 💾 Soumet le formulaire de mise à jour de la date
    document.getElementById(`updateDateForm-${rdvId}`).submit();
}

/**
 * Lorsqu’un admin change l’heure d’un RDV
 */
async function updateAdminHeure(rdvId, newHeure) {
    const form = document.getElementById(`updateHeureForm-${rdvId}`);
    const select = form.querySelector('select[name="heure"]');
    const date = select.dataset.date;

    // 🔍 Récupère les heures déjà prises (hors RDV courant)
    const taken = await fetchDisponibilites(date, rdvId);

    // ✅ Ajoute la nouvelle heure choisie à la liste des heures prises (visuellement)
    const newHeureHM = newHeure.slice(0, 5);
    if (!taken.some(h => h.slice(0, 5) === newHeureHM)) {
        taken.push(newHeureHM);
    }

    // 🔒 Désactive les options déjà prises, heures passées et week-ends
    disableOptions(select, taken, newHeure, date);

    // 💾 Soumet le formulaire de mise à jour de l’heure
    form.submit();
}
</script>


@endsection
