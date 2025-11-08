<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Avis;
use Illuminate\Support\Facades\Session;

class AvisController extends Controller
{
    // Afficher tous les avis
    public function index()
    {
        $avis = Avis::with('user')->orderByDesc('created_at')->get();
        return view('avis.index', compact('avis'));
    }

    // Formulaire pour créer un avis
    public function create()
    {
        return view('avis.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'note' => 'required|integer|min:1|max:5',
        'commentaire' => 'required|string|max:1000',
    ]);

    $currentUser = session('user'); // ton utilisateur connecté

    // Création de l'avis
    \App\Models\Avis::create([
        'user_id' => $currentUser->id,
        'note' => $request->note,
        'commentaire' => $request->commentaire,
    ]);

    // Redirection après POST pour éviter le double envoi
    return redirect()->route('accueil')->with('success', 'Merci pour votre avis !');
}


    public function accueil()
    {
        // Récupérer tous les avis avec l'utilisateur qui a laissé l'avis
        $avis = Avis::with('user')->orderByDesc('created_at')->get();

        return view('pages.accueil', compact('avis'));
    }
}
