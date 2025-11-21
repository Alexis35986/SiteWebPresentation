<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use PragmaRX\Google2FA\Google2FA;

class ForgotPasswordController extends Controller
{
    /**
     * Étape 1 : Formulaire pour saisir l'email
     */
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Étape 2 : Vérifie que l'email existe et redirige vers la vérification 2FA
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Aucun compte trouvé pour cet email.']);
        }

        if (!$user->google2fa_secret) {
            // Si pas de 2FA, on passe directement à la réinitialisation
            session(['reset_email' => $user->email]);
            return redirect()->route('password.reset.form');
        }

        // Sauvegarde temporaire de l'utilisateur pour vérification 2FA
        session(['2fa_reset_user_id' => $user->id]);

        return redirect()->route('password.verify2fa.form');
    }

    /**
     * Étape 3 : Affiche la page pour entrer le code Google Authenticator
     */
    public function show2faForm()
    {
        if (!session('2fa_reset_user_id')) {
            return redirect()->route('password.request')->withErrors(['error' => 'Session expirée ou invalide.']);
        }

        return view('auth.verify-2fa-reset');
    }

    /**
     * Étape 4 : Vérifie le code Google Authenticator avant de permettre le reset
     */
    public function verify2fa(Request $request)
    {
        $request->validate([
            'code' => 'required|digits:6',
        ]);

        $user = User::find(session('2fa_reset_user_id'));

        if (!$user) {
            return redirect()->route('password.request')->withErrors(['error' => 'Session expirée.']);
        }

        $google2fa = new Google2FA();
        $isValid = $google2fa->verifyKey($user->google2fa_secret, $request->code);

        if (!$isValid) {
            return back()->withErrors(['code' => 'Code de vérification invalide.']);
        }

        // ✅ Code correct → accès à la réinitialisation du mot de passe
        session(['reset_email' => $user->email]);
        session()->forget('2fa_reset_user_id');

        return redirect()->route('password.reset.form')
                         ->with('success', 'Vérification réussie. Vous pouvez maintenant réinitialiser votre mot de passe.');
    }
}
