<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\RendezVous;
use App\Models\Message;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminController extends Controller
{
    // Page d'administration : utilisateurs et RDV
    public function index()
    {
        $users = User::all();
        $rdvs = RendezVous::with('user')->orderBy('date', 'asc')->get();

        return view('admin.index', compact('users', 'rdvs'));
    }

    // Supprimer un utilisateur
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return back()->with('success', 'Utilisateur supprimé.');
    }

    // Modifier le rôle d'un utilisateur
    public function updateUserRole(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'role' => 'required|in:user,super',
        ]);

        $user->update(['role' => $request->role]);

        // Message automatique
        Message::create([
            'sender_id' => session('user')->id,
            'receiver_id' => $user->id,
            'subject' => 'Rôle mis à jour',
            'content' => "Votre rôle a été modifié en {$request->role}.",
        ]);

        return back()->with('success', 'Rôle de l’utilisateur mis à jour.');
    }

    // Confirmer un RDV
    public function approveRdv($id)
    {
        $rdv = RendezVous::findOrFail($id);
        $rdv->update(['status' => 'approuvé']);

        Message::create([
            'sender_id' => session('user')->id,
            'receiver_id' => $rdv->user_id,
            'subject' => 'Votre rendez-vous a été approuvé',
            'content' => "Votre rendez-vous du {$rdv->date->format('d/m/Y H:i')} a été maintenu.",
        ]);

        return back()->with('success', 'Rendez-vous approuvé et message envoyé.');
    }

    // Désapprouver un RDV
    public function disapproveRdv($id)
    {
        $rdv = RendezVous::findOrFail($id);
        $rdv->update(['status' => 'désapprouvé']);

        Message::create([
            'sender_id' => session('user')->id,
            'receiver_id' => $rdv->user_id,
            'subject' => 'Votre rendez-vous a été désapprouvé',
            'content' => "Votre rendez-vous du {$rdv->date->format('d/m/Y H:i')} ne peut pas être maintenu.",
        ]);

        return back()->with('success', 'Rendez-vous désapprouvé et message envoyé.');
    }

    // Supprimer un RDV
    public function deleteRdv($id)
    {
        $rdv = RendezVous::findOrFail($id);
        $rdv->delete();
        return back()->with('success', 'Rendez-vous supprimé.');
    }

    public function updateDateRdv(Request $request, $id)
{
    $rdv = Rendezvous::findOrFail($id);

    // ✅ Validation
    $request->validate([
        'date' => 'required|date',
    ]);

    // 🧾 Sauvegarde la nouvelle date
    $ancienneDate = $rdv->date;
    $rdv->update(['date' => $request->date]);

    // 📩 Message automatique à l'utilisateur
    Message::create([
        'sender_id' => session('user')->id, // l’admin connecté
        'receiver_id' => $rdv->user_id,     // le client concerné
        'subject' => 'Changement de date du rendez-vous',
        'content' => "Bonjour {$rdv->user->firstname}, votre rendez-vous initialement prévu le " .
                     Carbon::parse($ancienneDate)->format('d/m/Y') .
                     " a été reprogrammé au " . Carbon::parse($request->date)->format('d/m/Y') . ".",
    ]);

    return back()->with('success', 'Date du rendez-vous mise à jour et message envoyé.');
}
    public function updateHeureRdv(Request $request, $id)
{
    $rdv = Rendezvous::findOrFail($id);

    // ✅ Validation stricte
    $request->validate([
        'heure' => 'required|date_format:H:i',
    ]);

    // 🕐 Conversion format MySQL
    $heure = Carbon::createFromFormat('H:i', $request->heure)->format('H:i:s');

    // 🔍 Vérification de créneau déjà pris
    $dejaPris = Rendezvous::where('date', $rdv->date)
        ->where('heure', $heure)
        ->where('id', '!=', $rdv->id)
        ->exists();

    if ($dejaPris) {
        return back()->with('error', 'Ce créneau est déjà réservé. Veuillez en choisir un autre.');
    }

    // 🧾 Sauvegarde ancienne heure avant mise à jour
    $ancienneHeure = $rdv->heure;
    $rdv->update(['heure' => $request->input('heure')]);

    // 📩 Message automatique à l'utilisateur
    Message::create([
        'sender_id' => session('user')->id, // l’admin connecté
        'receiver_id' => $rdv->user_id,     // le client concerné
        'subject' => 'Modification de l’heure du rendez-vous',
        'content' => "Bonjour {$rdv->user->firstname}, votre rendez-vous du " .
                     Carbon::parse($rdv->date)->format('d/m/Y') .
                     " a été déplacé de " . substr($ancienneHeure, 0, 5) .
                     " à " . $request->heure . ".",
    ]);

    return back()->with('success', 'Heure du rendez-vous mise à jour et message envoyé.');
}
}
