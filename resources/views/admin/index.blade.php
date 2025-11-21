@extends('layouts.app')

@section('title', 'Admin')

@section('content')

<div class="min-h-screen bg-black px-6 py-20">

    <div class="max-w-7xl mx-auto bg-[#111] border border-white/10 rounded-2xl p-10">

        <h1 class="text-4xl font-light text-white text-center mb-12">
            Administration — <span class="text-[#ff7a1a] font-semibold">Super Utilisateur</span>
        </h1>


        <!-- SECTION UTILISATEURS -->
<section class="mb-16">
    <h2 class="text-2xl text-white font-semibold mb-6">Gestion des utilisateurs</h2>

    <!-- Barre de recherche -->
    <form method="GET" action="{{ route('admin.index') }}" class="mb-6 flex gap-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Rechercher un utilisateur..."
               class="w-1/3 bg-[#1b1b1b] border border-white/10 text-white rounded-xl px-4 py-3 placeholder-white/40">

        <input type="hidden" name="sort" value="{{ $sort }}">
        <input type="hidden" name="direction" value="{{ $direction }}">

        <button class="bg-[#ff7a1a] hover:bg-[#ff8a33] text-black font-semibold px-5 py-3 rounded-xl transition">
            Rechercher
        </button>
    </form>

    <!-- Tableau -->
    <div class="overflow-hidden rounded-xl border border-white/10">
        <table class="w-full text-white">
            <thead class="bg-white/10">
                <tr>
                    <th class="p-4 border-b border-white/10">ID</th>
                    <th class="p-4 border-b border-white/10">Prénom</th>
                    <th class="p-4 border-b border-white/10">Nom</th>
                    <th class="p-4 border-b border-white/10">Email</th>
                    <th class="p-4 border-b border-white/10">Téléphone</th>
                    <th class="p-4 border-b border-white/10">Rôle</th>
                    <th class="p-4 border-b border-white/10">Actions</th>
                </tr>
            </thead>

            <tbody class="bg-[#1a1a1a]">
                @forelse($users as $user)
                <tr class="border-b border-white/10 hover:bg-white/5 transition">
                    <td class="p-4">{{ $user->id }}</td>
                    <td class="p-4">{{ $user->firstname }}</td>
                    <td class="p-4">{{ $user->name }}</td>
                    <td class="p-4">{{ $user->email }}</td>
                    <td class="p-4">{{ $user->tel ?? '—' }}</td>
                    <td class="p-4">
                        <form method="POST" action="{{ route('admin.users.updateRole', $user->id) }}" class="flex items-center gap-2">
                            @csrf @method('PUT')
                            <select name="role" class="bg-[#111] border border-white/10 text-white rounded px-2 py-1">
                                <option value="user" @selected($user->role === 'user')>User</option>
                                <option value="super" @selected($user->role === 'super')>Super</option>
                            </select>
                            <button class="bg-[#ff7a1a] hover:bg-[#ff8a33] text-black px-4 py-2 rounded">
                                OK
                            </button>
                        </form>
                    </td>
                    <td class="p-4 flex flex-col gap-2">
                        <form method="POST" action="{{ route('admin.users.delete', $user->id) }}"
                              onsubmit="return confirm('Supprimer cet utilisateur ?')">
                            @csrf
                            <button class="bg-red-600 hover:bg-red-700 text-white px-4 py-1 rounded">
                                Supprimer
                            </button>
                        </form>

                        <a href="{{ route('admin.users.resetPasswordForm', $user->id) }}"
                           class="bg-yellow-500 hover:bg-yellow-600 text-black px-4 py-1 rounded text-center block">
                            Réinit. Mdp
                        </a>

                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-6 text-white/60">Aucun utilisateur trouvé.</td></tr>
                @endforelse

                <!-- Ligne création -->
                <tr class="border-b border-white/10">
                    <form method="POST" action="{{ route('admin.users.create') }}">
                        @csrf
                        <td class="p-4 text-white/70 italic">Nouveau</td>
                        <td class="p-4"><input type="text" name="firstname" required class="w-full bg-[#111] border border-white/10 text-white rounded px-2 py-1"></td>
                        <td class="p-4"><input type="text" name="name" required class="w-full bg-[#111] border border-white/10 text-white rounded px-2 py-1"></td>
                        <td class="p-4"><input type="email" name="email" required class="w-full bg-[#111] border border-white/10 text-white rounded px-2 py-1"></td>
                        <td class="p-4"><input type="text" name="tel" class="w-full bg-[#111] border border-white/10 text-white rounded px-2 py-1"></td>
                        <td class="p-4">
                            <select name="role" class="bg-[#111] border border-white/10 text-white rounded px-2 py-1">
                                <option value="user">User</option>
                                <option value="super">Super</option>
                            </select>
                        </td>
                        <td class="p-4">
                            <button class="bg-[#ff7a1a] hover:bg-[#ff8a33] text-black px-4 py-2 rounded">
                                Ajouter
                            </button>
                        </td>
                    </form>
                </tr>
            </tbody>
        </table>

        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </div>
</section>



        <!-- SECTION RDV -->
<section class="mb-16">
    <h2 class="text-2xl text-white font-semibold mb-6">Gestion des rendez-vous</h2>

    <form method="GET" class="mb-6 flex gap-3">
        <input type="text" name="rdv_search" value="{{ $rdvSearch }}"
            placeholder="Rechercher un rendez-vous..."
            class="w-1/3 bg-[#1b1b1b] border border-white/10 text-white rounded-xl px-4 py-3 placeholder-white/40">

        <button class="bg-[#ff7a1a] hover:bg-[#ff8a33] text-black font-semibold px-5 py-3 rounded-xl transition">
            Rechercher
        </button>
    </form>

    <div class="overflow-hidden rounded-xl border border-white/10">
        <table class="w-full text-white">
            <thead class="bg-white/10">
                <tr>
                    <th class="p-4">Prénom</th>
                    <th class="p-4">Nom</th>
                    <th class="p-4">Date</th>
                    <th class="p-4">Heure</th>
                    <th class="p-4 text-center">Statut</th>
                    <th class="p-4 text-center">Actions</th>
                </tr>
            </thead>

            <tbody class="bg-[#1a1a1a]">
                @forelse($rdvs as $rdv)
                <tr class="border-b border-white/10 hover:bg-white/5 transition">
                    <td class="p-4">{{ $rdv->user->firstname }}</td>
                    <td class="p-4">{{ $rdv->user->name }}</td>
                    <td class="p-4">{{ \Carbon\Carbon::parse($rdv->date)->format('d/m/Y') }}</td>
                    <td class="p-4">{{ substr($rdv->heure, 0, 5) }}</td>

                    <td class="p-4 text-center">
                        @switch($rdv->status)
                            @case('approuvé') <span class="text-green-400 font-semibold">✔ Approuvé</span> @break
                            @case('désapprouvé') <span class="text-red-400 font-semibold">✖ Désapprouvé</span> @break
                            @default <span class="text-white/60">⏳ En attente</span>
                        @endswitch
                    </td>

                    <td class="p-4 text-center">
                        <div class="flex justify-center gap-3">
                            @if(!$rdv->status || $rdv->status === 'en attente')
                                <form method="POST" action="{{ route('admin.rdv.approve', $rdv->id) }}">
                                    @csrf
                                    <button class="bg-green-500 hover:bg-green-600 px-3 py-1 rounded text-white">
                                        OK
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.rdv.disapprove', $rdv->id) }}">
                                    @csrf
                                    <button class="bg-red-500 hover:bg-red-600 px-3 py-1 rounded text-white">
                                        X
                                    </button>
                                </form>
                            @else
                                <span class="text-white/50 italic">Action effectuée</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-6 text-white/60">Aucun rendez-vous.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">
            {{ $rdvs->links() }}
        </div>
    </div>
</section>



        <!-- SECTION AVIS -->
<section class="mb-6">
    <h2 class="text-2xl text-white font-semibold mb-6">Avis utilisateurs</h2>

    <div class="overflow-hidden rounded-xl border border-white/10">
        <table class="w-full text-white">
            <thead class="bg-white/10">
                <tr>
                    <th class="p-4">Utilisateur</th>
                    <th class="p-4">Note</th>
                    <th class="p-4">Commentaire</th>
                    <th class="p-4">Date</th>
                    <th class="p-4 text-center">Actions</th>
                </tr>
            </thead>

            <tbody class="bg-[#1a1a1a]">
                @forelse($avis as $a)
                <tr class="border-b border-white/10 hover:bg-white/5 transition">
                    <td class="p-4">{{ $a->user->firstname }} {{ $a->user->name }}</td>
                    <td class="p-4">{{ $a->note }}/5</td>
                    <td class="p-4">{{ $a->commentaire }}</td>
                    <td class="p-4">{{ $a->created_at->format('d/m/Y H:i') }}</td>
                    <td class="p-4 text-center">
                        <form method="POST" action="{{ route('admin.avis.delete', $a->id) }}">
                            @csrf
                            <button class="bg-red-500 hover:bg-red-600 px-3 py-1 rounded text-white">
                                Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-6 text-white/60">Aucun avis.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">
            {{ $avis->links() }}
        </div>
    </div>
</section>

    </div>
</div>

@endsection
