<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ResetPasswordController extends Controller
{
    /**
     * Étape 5 : Affiche le formulaire de réinitialisation du mot de passe
     */
    public function showResetForm()
    {
        if (!session('reset_email')) {
            return redirect()->route('password.request')
                ->withErrors(['error' => 'Accès non autorisé ou session expirée.']);
        }

        return view('auth.reset-password');
    }

    /**
     * Étape 6 : Met à jour le mot de passe avec vérifications de sécurité
     */
    public function reset(Request $request)
    {
        $validated = $request->validate([
            'password' => [
                'required', 'confirmed', 'min:8',
                'regex:/[A-Z]/',     // au moins une majuscule
                'regex:/[a-z]/',     // au moins une minuscule
                'regex:/[0-9]/',     // au moins un chiffre
                'regex:/[\W_]/',     // au moins un caractère spécial
            ],
        ], [
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.regex' => 'Le mot de passe doit contenir une majuscule, une minuscule, un chiffre et un caractère spécial.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        ]);

        $user = User::where('email', session('reset_email'))->firstOrFail();

        $user->password = Hash::make($validated['password']);
        $user->save();

        session()->forget('reset_email');

        return redirect()->route('connect')
            ->with('success', '✅ Votre mot de passe a été réinitialisé avec succès. Vous pouvez maintenant vous connecter.');
    }
}
