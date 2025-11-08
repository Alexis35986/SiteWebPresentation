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
        $userId = session('user.id');

        if (!$userId) {
            return redirect('/connect')->with('error', 'Vous devez être connecté pour prendre un rendez-vous.');
        }

        // ✅ Validation stricte
        $validated = $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'heure' => 'required',
            'motif' => 'required|string|max:1000',
        ], [
            'date.required' => 'Veuillez sélectionner une date.',
            'date.date' => 'La date doit être valide.',
            'date.after_or_equal' => 'La date ne peut pas être antérieure à aujourd\'hui.',
            'heure.required' => 'Veuillez choisir une heure.',
            'motif.required' => 'Veuillez indiquer un motif.',
            'motif.max' => 'Le motif est trop long (maximum 1000 caractères).',
        ]);

        Rendezvous::create([
            'user_id' => $userId,
            'date' => $validated['date'],
            'heure' => $validated['heure'],
            'motif' => $validated['motif'],
        ]);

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
                            ->whereTime('heure', '<', $now->toTimeString());
                      });
            })
            ->delete();

        // ✅ Récupération uniquement des rendez-vous à venir
        $rendezvous = Rendezvous::where('user_id', $userId)
            ->where(function ($query) use ($now) {
                $query->whereDate('date', '>', $now->toDateString())
                      ->orWhere(function ($q) use ($now) {
                          $q->whereDate('date', '=', $now->toDateString())
                            ->whereTime('heure', '>=', $now->toTimeString());
                      });
            })
            ->orderBy('date', 'asc')
            ->orderBy('heure', 'asc')
            ->get();

        return view('pages.vosRdv', compact('rendezvous'))
            ->with('success', 'Les rendez-vous passés ont été supprimés automatiquement.');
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

    $query = Rendezvous::where('date', $date);
    
    if ($excludeId) {
        $query->where('id', '!=', $excludeId);
    }

    $heuresPrises = $query->pluck('heure')->toArray();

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
