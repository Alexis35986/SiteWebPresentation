<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    /**
     * Affiche le formulaire pour entrer l'email.
     */
    public function showForgotForm()
    {
        return view('auth.forgot-password'); 
    }

    /**
     * Envoie le lien de réinitialisation par e-mail.
     */
    public function sendResetLinkEmail(Request $request)
    {
        // Validation du champ email
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        // Envoi du lien de réinitialisation
        $status = Password::sendResetLink(
            $request->only('email')
        );

        // Retour avec succès ou erreur
        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('success', 'Le lien de réinitialisation a été envoyé à votre adresse e-mail.');
        }

        return back()->withErrors(['email' => 'Impossible d’envoyer le lien de réinitialisation.']);
    }
}
