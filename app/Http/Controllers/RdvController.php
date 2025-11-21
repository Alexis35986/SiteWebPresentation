<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Rendezvous;
use Carbon\Carbon;

class RdvController extends Controller
{
    /** 
     * Affiche le formulaire pour prendre un rendez-vous
     */
    public function index()
    {
        return view('pages.rdv');
    }

    /** 
     * Enregistre un nouveau rendez-vous
     */
    public function store(Request $request)
{
    $user = session('user');

    if (!$user || !isset($user->id)) {
        return redirect('/connect')->with('error', 'Vous devez être connecté pour prendre un rendez-vous.');
    }

    $userId = $user->id;

    // Validation
    $validated = $request->validate([
        'date'  => 'required|date|after_or_equal:today',
        'heure' => 'required',
        'motif' => 'required|string|max:1000',
    ]);

    // Créneau déjà pris ?
    $exists = Rendezvous::where('date', $validated['date'])
        ->where('heure', $validated['heure'])
        ->exists();

    if ($exists) {
        return back()->with('error', 'Ce créneau horaire est déjà réservé.');
    }

    // Déjà un RDV le même jour ?
    $userHasRdvSameDay = Rendezvous::where('user_id', $userId)
        ->where('date', $validated['date'])
        ->exists();

    if ($userHasRdvSameDay) {
        return back()->with('error', 'Vous avez déjà un rendez-vous ce jour-là.');
    }

    // Enregistrement
    Rendezvous::create([
        'user_id' => $userId,
        'date'    => $validated['date'],
        'heure'   => $validated['heure'],
        'motif'   => $validated['motif'],
    ]);

    // 🔔 Envoie un message interne aux admins
    $admins = \App\Models\User::where('role', 'super')->get();

    foreach ($admins as $admin) {
        \App\Models\Message::create([
            'sender_id'   => $userId,
            'receiver_id' => $admin->id,
            'subject'     => 'Nouveau rendez-vous',
            'content'     => "Un rendez-vous a été pris par l'utilisateur : {$user->firstname} {$user->lastname}.
                              📅 Date : {$validated['date']}
                              🕒 Heure : {$validated['heure']}
                              📝 Motif : {$validated['motif']}",
        ]);
    }

    return redirect()->route('rdv.vos')->with('success', 'Votre rendez-vous a bien été enregistré !');
}



    /** 
     * Affiche les rendez-vous de l'utilisateur
     * ✅ Supprime automatiquement ceux dont la date/heure sont passées
     */
    public function vosRdv()
{
    $userId = session('user.id');
    $now = Carbon::now();

    // 🔥 Suppression des rendez-vous expirés
    Rendezvous::where('user_id', $userId)
        ->where(function ($query) use ($now) {
            $query->whereDate('date', '<', $now->toDateString())
                  ->orWhere(function ($q) use ($now) {
                      $q->whereDate('date', '=', $now->toDateString())
                        ->whereTime('heure', '<', $now->format('H:i:s'));
                  });
        })
        ->delete();

    // ✅ Récupération uniquement des rendez-vous à venir
    $rendezvous = Rendezvous::where('user_id', $userId)
        ->where(function ($query) use ($now) {
            $query->whereDate('date', '>', $now->toDateString())
                  ->orWhere(function ($q) use ($now) {
                      $q->whereDate('date', '=', $now->toDateString())
                        ->whereTime('heure', '>=', $now->format('H:i:s'));
                  });
        })
        ->orderBy('date', 'asc')
        ->orderBy('heure', 'asc')
        ->get();

    return view('pages.vosRdv', compact('rendezvous'));
}


    /** 
     * Annuler un rendez-vous
     */
    public function annuler($id)
{
    $userId = session('user.id');
    $rdv = Rendezvous::where('id', $id)
                    ->where('user_id', $userId)
                    ->firstOrFail();

    // 🔔 Envoie un message interne aux admins
    $admins = \App\Models\User::where('role', 'super')->get();

    foreach ($admins as $admin) {
        \App\Models\Message::create([
            'sender_id'   => $userId,
            'receiver_id' => $admin->id,
            'subject'     => 'Rendez-vous annulé',
            'content'     => "Un rendez-vous a été annulé par l'utilisateur : {$rdv->user->firstname} {$rdv->user->lastname}.
                              📅 Date : {$rdv->date}
                              🕒 Heure : {$rdv->heure}",
        ]);
    }

    // Suppression
    $rdv->delete();

    return redirect()->route('rdv.vos')->with('success', 'Le rendez-vous a été annulé avec succès.');
}


    /** 
     * Reprogrammer un rendez-vous
     */
    public function reprogrammer(Request $request, $id)
    {
        $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'heure' => 'required|date_format:H:i',
        ]);

        $rdv = Rendezvous::findOrFail($id);

        // Vérifie si le créneau est déjà pris
        $dejaPris = Rendezvous::where('date', $request->date)
            ->where('heure', $request->heure)
            ->where('id', '!=', $id)
            ->exists();

        if ($dejaPris) {
            return redirect()->route('rdv.vos')->with('error', 'Ce créneau est déjà réservé. Veuillez en choisir un autre.');
        }

        $rdv->update([
            'date' => $request->input('date'),
            'heure' => $request->input('heure'),
        ]);

        return redirect()->route('rdv.vos')->with('success', 'Le rendez-vous a été reprogrammé avec succès !');
    }

    /** 
     * Récupère les heures déjà réservées pour une date donnée (AJAX)
     */
    public function disponibilites(Request $request)
{
    $date = $request->get('date');
    $excludeId = $request->get('exclude_id');

    if (!$date) return response()->json([]);

    $query = Rendezvous::whereDate('date', $date);

    if ($excludeId) {
        $query->where('id', '!=', $excludeId);
    }

    // On convertit "13:00:00" -> "13:00"
    $heuresPrises = $query->pluck('heure')
        ->map(fn($h) => substr($h, 0, 5))
        ->toArray();

    return response()->json($heuresPrises);
}




    /** 
     * Vérifie si un créneau est déjà pris (facultatif, utilitaire)
     */
    public static function isSlotTaken($date, $heure)
    {
        return Rendezvous::whereDate('date', $date)
            ->whereTime('heure', $heure)
            ->exists();
    }

    
}
