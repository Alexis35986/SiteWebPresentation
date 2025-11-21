<?php

use PragmaRX\Google2FA\Google2FA;

class TwoFactorController extends Controller
{
    // Afficher le formulaire 2FA (avec QR code)
    public function showForm()
    {
        $google2fa = new Google2FA();
        $user = Auth::user();

        // Générer ou récupérer la clé secrète
        if (!$user->google2fa_secret) {
            $secret = $user->generateGoogle2FASecret();
        } else {
            $secret = $user->google2fa_secret;
        }

        // Générer l'URL du code QR
        $google2fa_url = $google2fa->getQRCodeUrl(
            config('app.name'),  // Nom de votre application
            $user->email,        // Identifiant de l'utilisateur
            $secret              // La clé secrète générée
        );

        return view('auth.two-factor', [
            'google2fa_url' => $google2fa_url
        ]);
    }

    // Vérifier le code 2FA
    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|numeric',
        ]);

        $user = Auth::user();

        if ($user->verifyGoogle2FACode($request->code)) {
            $user->update(['two_factor_verified' => true]);

            return redirect()->route('home');
        }

        return back()->withErrors(['code' => 'Le code 2FA est invalide']);
    }
}
