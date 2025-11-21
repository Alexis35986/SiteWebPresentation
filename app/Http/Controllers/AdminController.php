<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\RendezVous;
use App\Models\Message;
use App\Models\Settings;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function index(Request $request)
{
    // === Utilisateurs ===
    $sort = $request->get('sort', 'id');
    $direction = $request->get('direction', 'asc');
    $search = $request->get('search');

    $users = User::select('id','firstname','name','email','tel','role')
        ->when($search, function ($query, $search) {
            return $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('firstname', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('tel', 'like', "%{$search}%")
                  ->orWhere('id', 'like', "%{$search}%");
            });
        })
        ->when(in_array($sort, ['id','firstname','name','email','role','tel']),
            fn($query) => $query->orderBy($sort, $direction),
            fn($query) => $query->orderBy('id', 'asc')
        )
        ->paginate(20) // 20 par page
        ->withQueryString();

    // === Rendez-vous ===
    $rdvSort = $request->get('rdv_sort', 'date');
    $rdvDirection = $request->get('rdv_direction', 'asc');
    $rdvSearch = $request->get('rdv_search');

    $rdvs = RendezVous::select('id','user_id','date','heure','status')
        ->with('user:id,firstname,name,email')
        ->when($rdvSearch, function ($query, $rdvSearch) {
            return $query->where(function ($q) use ($rdvSearch) {
                $q->where('date', 'like', "%{$rdvSearch}%")
                  ->orWhere('heure', 'like', "%{$rdvSearch}%")
                  ->orWhereHas('user', function ($q2) use ($rdvSearch) {
                      $q2->where('name', 'like', "%{$rdvSearch}%")
                         ->orWhere('firstname', 'like', "%{$rdvSearch}%")
                         ->orWhere('email', 'like', "%{$rdvSearch}%");
                  });
            });
        })
        ->orderBy($rdvSort, $rdvDirection)
        ->paginate(20)
        ->withQueryString();

    // === Avis ===
    $avis = \App\Models\Avis::select('id','user_id','note','commentaire','created_at')
        ->with('user:id,firstname,name')
        ->orderBy('created_at', 'desc')
        ->paginate(20)
        ->withQueryString();

    return view('admin.index', compact(
        'users',
        'rdvs',
        'sort',
        'direction',
        'search',
        'rdvSort',
        'rdvDirection',
        'rdvSearch',
        'avis'
    ));
}


public function showResetPasswordForm($id)
{
    $user = User::findOrFail($id);
    return view('admin.resetPswd', compact('user'));
}

public function resetPasswordManual(Request $request, $id)
{
    $request->validate([
        'password' => 'required|min:6|confirmed',
    ]);

    $user = User::findOrFail($id);

    $user->update([
        'password' => bcrypt($request->password)
    ]);

    Message::create([
        'sender_id'   => session('user')->id,
        'receiver_id' => $user->id,
        'subject'     => 'Votre mot de passe a été modifié',
        'content'     => "Votre mot de passe a été mis à jour par un administrateur."
    ]);

    return redirect()->route('admin.index')->with('success', "Mot de passe mis à jour !");
}


    public function createUser(Request $request)
{
    $request->validate([
        'firstname' => 'required|string|max:255',
        'name'      => 'required|string|max:255',
        'email'     => 'required|email|unique:users,email',
        'role'      => 'required|in:user,super',
        'tel'       => 'nullable|string|max:20',
    ]);

    // 🔒 Mot de passe par défaut
    $defaultPassword = "Azerty123@";

    User::create([
        'firstname' => $request->firstname,
        'name'      => $request->name,
        'email'     => $request->email,
        'tel'       => $request->tel,
        'password'  => bcrypt($defaultPassword),
        'role'      => $request->role,
        'two_factor_enabled' => 0,
    ]);

    return redirect()->back()
        ->with('success', "Utilisateur créé ! Mot de passe par défaut : $defaultPassword");
}




    public function deleteUser($id)
    {
        User::findOrFail($id)->delete();
        return back()->with('success','Utilisateur supprimé.');
    }

    public function updateUserRole(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate(['role' => 'required|in:user,super']);

        $user->update(['role' => $request->role]);

        Message::create([
            'sender_id'   => session('user')->id,
            'receiver_id' => $user->id,
            'subject'     => 'Rôle mis à jour',
            'content'     => "Votre rôle a été modifié en {$request->role}.",
        ]);

        return back()->with('success','Rôle mis à jour.');
    }

    public function approveRdv($id)
    {
        $rdv = RendezVous::findOrFail($id);

        $rdv->update(['status'=>'approuvé']);

        $dateText  = Carbon::parse($rdv->date)->format('d/m/Y');
        $heureText = substr($rdv->heure,0,5);

        Message::create([
            'sender_id'=>session('user')->id,
            'receiver_id'=>$rdv->user_id,
            'subject'=>'Rendez-vous approuvé',
            'content'=>"Votre rendez-vous du {$dateText} à {$heureText} a été approuvé."
        ]);

        return back()->with('success','Rendez-vous approuvé.');
    }

    public function disapproveRdv($id)
    {
        $rdv = RendezVous::findOrFail($id);

        $dateText  = Carbon::parse($rdv->date)->format('d/m/Y');
        $heureText = substr($rdv->heure,0,5);

        Message::create([
            'sender_id'=>session('user')->id,
            'receiver_id'=>$rdv->user_id,
            'subject'=>'Rendez-vous refusé',
            'content'=>"Votre rendez-vous du {$dateText} à {$heureText} n'a pas pu être maintenu."
        ]);

        $rdv->delete();

        return back()->with('success','RDV refusé et supprimé.');
    }

    public function deleteRdv($id)
    {
        RendezVous::findOrFail($id)->delete();
        return back()->with('success','RDV supprimé.');
    }

    public function updateDateRdv(Request $request, $id)
    {
        $rdv = RendezVous::findOrFail($id);

        $request->validate(['date'=>'required|date']);

        $ancienne = $rdv->date;
        $rdv->update(['date'=>$request->date]);

        Message::create([
            'sender_id'=>session('user')->id,
            'receiver_id'=>$rdv->user_id,
            'subject'=>"Changement de date",
            'content'=>"Votre rendez-vous prévu le " . Carbon::parse($ancienne)->format('d/m/Y') .
                       " est déplacé au ".Carbon::parse($request->date)->format('d/m/Y')."."
        ]);

        return back()->with('success','Date mise à jour.');
    }

    public function updateHeureRdv(Request $request, $id)
    {
        $rdv = RendezVous::findOrFail($id);

        $request->validate(['heure'=>'required|date_format:H:i']);

        $heure = Carbon::createFromFormat('H:i',$request->heure)->format('H:i:s');

        $existe = RendezVous::where('date',$rdv->date)
            ->where('heure',$heure)
            ->where('id','!=',$rdv->id)
            ->exists();

        if ($existe) {
            return back()->with('error','Ce créneau est déjà réservé.');
        }

        $ancienne = $rdv->heure;
        $rdv->update(['heure'=>$request->heure]);

        Message::create([
            'sender_id'=>session('user')->id,
            'receiver_id'=>$rdv->user_id,
            'subject'=>'Changement d’horaire',
            'content'=>"Votre RDV du ".Carbon::parse($rdv->date)->format('d/m/Y').
                       " passe de ".substr($ancienne,0,5)." à ".$request->heure."."
        ]);

        return back()->with('success','Heure mise à jour.');
    }

    public function deleteAvis($id)
    {
        \App\Models\Avis::findOrFail($id)->delete();
        return back()->with('success','Avis supprimé.');
    }
}
