<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rendezvous;
use Carbon\Carbon;
use App\Models\Avis;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class StatistiquesController extends Controller
{
    public function index()
    {
        $currentMonth = Carbon::now()->month; // retourne un entier
        $currentYear = Carbon::now()->year;

        // RDV par jour
        $rdvParJour = Rendezvous::selectRaw("DAY(`date`) AS day, COUNT(*) AS total")
            ->whereMonth('date', $currentMonth)
            ->whereYear('date', $currentYear)
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        // RDV par mois
        $rdvParMois = Rendezvous::selectRaw("MONTH(`date`) AS month, COUNT(*) AS total")
            ->whereYear('date', $currentYear)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Statistiques supplémentaires
        $nbUsers = User::count();
        $nbAvis = Avis::count();

        return view('statistiques', [
            'rdvParJour' => $rdvParJour->toArray(),
            'rdvParMois' => $rdvParMois->toArray(),
            'nbUsers' => $nbUsers,
            'nbAvis' => $nbAvis,
        ]);
    }
}
