<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use PragmaRX\Google2FA\Google2FA;

class UserController extends Controller
{
    /* -------------------------- INSCRIPTION -------------------------- */
    public function store(Request $request)
    {
        $request->validate([
            'firstname' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'tel' => 'required|string|max:20',
            'mdp' => 'required|string|min:6|confirmed',
        ]);

        // 🔹 Création de l’utilisateur
        $user = User::create([
            'firstname' => $request->firstname,
            'name' => $request->name,
            'email' => $request->email,
            'tel' => $request->tel,
            'password' => bcrypt($request->mdp),
        ]);

        // 🔹 Génération du secret 2FA
        $google2fa = new Google2FA();
        $secret = $google2fa->generateSecretKey();

        // 🔹 Enregistrement du secret dans la base
        $user->google2fa_secret = $secret;
        $user->save();

        // 🔹 Stocker l’utilisateur temporairement pour la suite
        session(['pending_2fa_user_id' => $user->id]);

        // 🔹 Rediriger vers la page d’activation 2FA
        return redirect()->route('2fa.enable.form');
    }

    /* -------------------------- PAGE D’AFFICHAGE DU QR CODE -------------------------- */
    public function showEnable2faForm()
    {
        $userId = session('pending_2fa_user_id');
        if (!$userId) {
            return redirect()->route('inscription')->with('error', 'Aucun utilisateur en attente d’activation 2FA.');
        }

        $user = User::find($userId);
        if (!$user) {
            return redirect()->route('inscription')->with('error', 'Utilisateur introuvable.');
        }

        $google2fa = new Google2FA();
        $google2fa_url = $google2fa->getQRCodeUrl(
    'WebCrea', // Nom de ton app
    $user->email,
    $user->google2fa_secret
);

$writer = new \BaconQrCode\Writer(
    new \BaconQrCode\Renderer\ImageRenderer(
        new \BaconQrCode\Renderer\RendererStyle\RendererStyle(200),
        new \BaconQrCode\Renderer\Image\SvgImageBackEnd()
    )
);
$qrCode = $writer->writeString($google2fa_url);


        return view('auth.enable2fa', [
            'qrCode' => $qrCode,
            'secret' => $user->google2fa_secret,
            'email' => $user->email,
        ]);
    }

    /* -------------------------- VALIDATION DU CODE 2FA APRÈS INSCRIPTION -------------------------- */
    public function verifyAndEnable2faDuringSignup(Request $request)
    {
        $request->validate([
            'code' => 'required|digits:6',
        ]);

        $userId = session('pending_2fa_user_id');
        if (!$userId) {
            return redirect()->route('inscription')->with('error', 'Session expirée, veuillez vous réinscrire.');
        }

        $user = User::find($userId);
        if (!$user) {
            return redirect()->route('inscription')->with('error', 'Utilisateur introuvable.');
        }

        $google2fa = new Google2FA();
        $isValid = $google2fa->verifyKey($user->google2fa_secret, $request->code);

        if (!$isValid) {
            return back()->withErrors(['code' => 'Code 2FA invalide, veuillez réessayer.']);
        }

        // ✅ Activation de la double authentification
        $user->two_factor_enabled = true;
        $user->save();

        // 🔹 Nettoyage de la session temporaire
        session()->forget('pending_2fa_user_id');

        // 🔹 Redirection vers la connexion
        return redirect()->route('login')->with('success', 'Double authentification activée ! Vous pouvez maintenant vous connecter.');
    }

    /* -------------------------- FORMULAIRE DE CONNEXION -------------------------- */
    public function showLoginForm()
    {
        return view('pages.connect');
    }

    /* -------------------------- CONNEXION -------------------------- */
    public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'mdp' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    // Vérification email / mot de passe
    if (!$user || !Hash::check($request->mdp, $user->password)) {
        return back()->with('error', 'Email ou mot de passe incorrect.');
    }

    // 🔹 Gestion de la 2FA
    // Si la 2FA est activée pour cet utilisateur mais qu'il n'a pas encore de secret
    if ($user->two_factor_enabled && empty($user->google2fa_secret)) {
        $google2fa = new Google2FA();
        $user->google2fa_secret = $google2fa->generateSecretKey();
        $user->save();
    }

    // 🔹 Sauvegarde temporaire pour vérification 2FA
    session(['user_for_2fa' => $user]);

    // 🔹 Redirection vers le formulaire de saisie du code 2FA si activé
    if ($user->two_factor_enabled) {
        return redirect()->route('2fa.form');
    }

    // 🔹 Sinon, connexion directe sans 2FA
    session(['user' => $user, '2fa_verified' => false]);
    session()->forget('user_for_2fa');

    return redirect()->route('espace.user')->with('success', 'Connexion réussie !');
}



    /* -------------------------- FORMULAIRE DE VÉRIFICATION 2FA (CONNEXION) -------------------------- */
    public function show2faForm()
{
    $user = session('user_for_2fa');

    if (!$user) {
        return redirect()->route('login')->with('error', 'Veuillez vous connecter d’abord.');
    }

    // 🔹 Si l'utilisateur n'a pas activé la 2FA, on le redirige directement
    if (!$user->two_factor_enabled) {
        session(['user' => $user, '2fa_verified' => false]);
        session()->forget('user_for_2fa');
        return redirect()->route('espace.user')->with('success', 'Connexion réussie !');
    }

    // 🔹 Sinon, on continue vers le formulaire 2FA
    return view('auth.2fa', ['user' => $user]);
}


    /* -------------------------- VÉRIFICATION DU CODE 2FA (CONNEXION) -------------------------- */
    public function verify2fa(Request $request)
{
    $request->validate([
        'code' => 'required|numeric|digits:6',
    ]);

    $user = session('user_for_2fa');
    if (!$user) {
        return redirect()->route('login')->with('error', 'Session expirée. Veuillez recommencer.');
    }

    $google2fa = new \PragmaRX\Google2FA\Google2FA();
    $isValid = $google2fa->verifyKey($user->google2fa_secret, $request->code);

    if ($isValid) {
        // Marquer comme vérifié dans la session
        session(['user' => $user, '2fa_verified' => true]);
        session()->forget('user_for_2fa');

        return redirect()->route('espace.user')->with('success', 'Authentification réussie !');
    }

    return back()->with('error', 'Code 2FA incorrect.');
}


    /* -------------------------- DÉCONNEXION -------------------------- */
    public function logout(Request $request)
    {
        session()->forget(['user', 'user_for_2fa']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('accueil')->with('success', 'Vous êtes déconnecté(e).');
    }

    /* -------------------------- ESPACE UTILISATEUR -------------------------- */
    public function espaceUser()
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login')->with('error', 'Veuillez vous connecter d’abord.');
        }

        return view('pages.espaceUser', compact('user'));
    }

    // --------------------------
    // Mise à jour du profil
    // --------------------------
    public function update(Request $request)
    {
        $sessionUser = session('user');
        if (!$sessionUser) {
            return redirect()->route('login')->with('error', 'Veuillez vous connecter.');
        }

        // Validation avec ajout de la règle pour le téléphone (uniqueness, sauf pour l'utilisateur actuel)
        $request->validate([
            'firstname' => 'required|string|max:50',
            'name'      => 'required|string|max:50',
            'email'     => 'required|email|max:150|unique:users,email,' . $sessionUser->id,
            'tel'       => 'nullable|string|max:25|unique:users,tel,' . $sessionUser->id, // Vérification de l'unicité du téléphone sauf pour l'utilisateur actuel
            'password'  => 'nullable|string|min:6|confirmed',
        ]);

        $user = User::find($sessionUser->id);
        if (!$user) {
            session()->forget('user');
            return redirect()->route('login')->with('error', 'Utilisateur introuvable.');
        }

        $user->firstname = $request->firstname;
        $user->name      = $request->name;
        $user->email     = $request->email;
        $user->tel       = $request->tel;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        session(['user' => $user]);

        return redirect()->route('espace.user')->with('success', 'Profil mis à jour avec succès.');
    }
// --------------------------
    // Supprimer le compte
    // --------------------------
    public function destroy(Request $request)
    {
        $sessionUser = session('user');
        if (!$sessionUser) {
            return redirect()->route('login')->with('error', 'Veuillez vous connecter avant de supprimer le compte.');
        }

        $user = User::find($sessionUser->id);
        if (!$user) {
            session()->forget('user');
            return redirect()->route('login')->with('error', 'Utilisateur introuvable.');
        }

        $user->delete();

        // Nettoyer la session
        session()->forget('user');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('accueil')->with('success', 'Votre compte a été supprimé avec succès.');
    }
}