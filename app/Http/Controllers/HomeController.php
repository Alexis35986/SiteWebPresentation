<?php

namespace App\Http\Controllers;

use App\Models\Avis;
use App\Models\Message;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Récupération des avis avec les informations utilisateurs
        $avis = Avis::with('user')->latest()->take(10)->get();

        // Vérification des nouveaux messages pour l'utilisateur connecté
        $nouveauxMessages = 0;
        if (session('user')) {
            $userId = session('user')->id;
            $nouveauxMessages = Message::where('receiver_id', $userId)
                ->where('is_read', false)
                ->count();
        }

        // Retourner la vue avec headers anti-cache pour gérer le retour navigateur
        return response()
            ->view('pages.accueil', compact('avis', 'nouveauxMessages'))
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }
}
