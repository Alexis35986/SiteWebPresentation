<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PragmaRX\Google2FA\Google2FA;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use App\Models\User;


class TwoFactorController extends Controller
{
    // Étape 1 : Génération du QR Code pour activer 2FA
    public function enable2FA()
{
    $user = auth()->user();

    // Génère un secret (exemple)
    $google2fa = app('pragmarx.google2fa');
    $secret = $google2fa->generateSecretKey();

    // Sauvegarde dans la base
    $user->google2fa_secret = $secret;
    $user->save();

    // Génération du QR Code manuellement
    $renderer = new ImageRenderer(
        new RendererStyle(200),
        new SvgImageBackEnd()
    );
    $writer = new Writer($renderer);
    $qrCodeSvg = $writer->writeString(
        $google2fa->getQRCodeUrl(
            'MonSite',
            $user->email,
            $secret
        )
    );

    return view('auth.enable2fa', ['qrCode' => $qrCodeSvg]);
}

    // Étape 2 : Vérification du code à 6 chiffres
   public function verifyAndEnable2fa(Request $request)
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

    // ✅ Activation de la double authentification en BDD
    $user->two_factor_enabled = 1;
    $user->save();

    // 🔹 Nettoyage de la session temporaire
    session()->forget('pending_2fa_user_id');

    // 🔹 Connecter l'utilisateur en session (flow simple sans Auth::login())
    // Si tu préfères utiliser Laravel Auth, fait Auth::login($user);
    session(['user' => $user, '2fa_verified' => true]);

    // 🔹 Rediriger vers l'espace utilisateur
    return redirect()->route('espace.user')->with('success', 'Double authentification activée et vous êtes connecté !');
}


     public function showResetForm()
    {
        return view('auth.verify-2fa-reset');
    }

    /**
     * Confirme la désactivation du 2FA après vérification du mot de passe.
     */
    public function confirmReset(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        $user = Auth::user();

        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Mot de passe incorrect.');
        }

        // Désactivation du 2FA
        $user->google2fa_secret = null;
        $user->save();

        return back()->with('success', 'La double authentification a été désactivée avec succès.');
    }

    public function skip2fa()
{
    $userId = session('pending_2fa_user_id');

    if (!$userId) {
        return redirect()->route('inscription')->with('error', 'Session expirée.');
    }

    $user = User::find($userId);

    if (!$user) {
        return redirect()->route('inscription')->with('error', 'Utilisateur introuvable.');
    }

    // Ne pas activer la 2FA → two_factor_enabled reste à 0

    // Connexion simple
    session(['user' => $user, '2fa_verified' => false]);

    // Suppression de l'id temp
    session()->forget('pending_2fa_user_id');

    return redirect()->route('espace.user')->with('success', 'Inscription terminée sans double authentification.');
}

public function disable2faByUser(Request $request)
{
    $user = session('user');
    if (!$user) {
        return redirect()->route('login')->with('error', 'Veuillez vous connecter.');
    }

    $userModel = \App\Models\User::find($user->id);
    if (!$userModel) {
        session()->forget('user');
        return redirect()->route('login')->with('error', 'Utilisateur introuvable.');
    }

    // Désactiver la 2FA
    $userModel->two_factor_enabled = 0;
    $userModel->save();

    // Mettre à jour la session
    session(['user' => $userModel]);

    return redirect()->route('espace.user')->with('success', 'Double authentification désactivée.');
}

public function enable2FAByUserForm()
{
    $user = session('user'); // ou Auth::user() si tu utilises auth()

    if (!$user) {
        return redirect()->route('login')->with('error', 'Veuillez vous connecter.');
    }

    $userModel = User::find($user->id);

    // Génération du secret si inexistant
    $google2fa = new Google2FA();
    if (empty($userModel->google2fa_secret)) {
        $secret = $google2fa->generateSecretKey();
        $userModel->google2fa_secret = $secret;
        $userModel->save();
    } else {
        $secret = $userModel->google2fa_secret;
    }

    // Génération du QR code
    $qrCodeUrl = $google2fa->getQRCodeUrl(
        'MonSite', 
        $userModel->email, 
        $secret
    );

    $writer = new \BaconQrCode\Writer(
        new \BaconQrCode\Renderer\ImageRenderer(
            new \BaconQrCode\Renderer\RendererStyle\RendererStyle(200),
            new \BaconQrCode\Renderer\Image\SvgImageBackEnd()
        )
    );

    $qrCodeSvg = $writer->writeString($qrCodeUrl);

    return view('auth.enable2fa_byuser', [
        'qrCode' => $qrCodeSvg
    ]);
}

public function verifyAndEnable2FAByUser(Request $request)
{
    $request->validate([
        'code' => 'required|digits:6',
    ]);

    $user = session('user'); 
    if (!$user) {
        return redirect()->route('login')->with('error', 'Veuillez vous connecter.');
    }

    $userModel = User::find($user->id);
    if (!$userModel) {
        session()->forget('user');
        return redirect()->route('login')->with('error', 'Utilisateur introuvable.');
    }

    $google2fa = new Google2FA();
    $isValid = $google2fa->verifyKey($userModel->google2fa_secret, $request->code);

    if (!$isValid) {
        return back()->withErrors(['code' => 'Code 2FA invalide, veuillez réessayer.']);
    }

    // Activation 2FA en BDD
    $userModel->two_factor_enabled = 1;
    $userModel->save();

    // Mettre à jour la session
    session(['user' => $userModel]);

    return redirect()->route('espace.user')->with('success', 'Double authentification activée avec succès !');
}



}
