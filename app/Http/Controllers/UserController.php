<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    // --------------------------
    // Inscription
    // --------------------------
    public function store(Request $request)
    {
        // Validation des données avec règles personnalisées pour le mot de passe
        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'tel'       => 'required|string|unique:users,tel', // Vérification de l'unicité du téléphone
            'mdp'       => [
                'required',
                'confirmed',
                'min:8',                          // Longueur minimale de 8 caractères
                'regex:/[A-Z]/',                  // Au moins une majuscule
                'regex:/[a-z]/',                  // Au moins une minuscule
                'regex:/[0-9]/',                  // Au moins un chiffre
                'regex:/[\W_]/',                  // Au moins un caractère spécial
            ],
        ], [
            'firstname.required' => 'Le prénom est obligatoire.',
            'name.required'      => 'Le nom est obligatoire.',
            'email.required'     => 'L\'email est obligatoire.',
            'email.email'        => 'L\'email doit être une adresse valide.',
            'email.unique'       => 'Cet email est déjà utilisé.',
            'tel.required'       => 'Le numéro de téléphone est obligatoire.',
            'tel.unique'         => 'Ce numéro de téléphone est déjà utilisé.', // Message d'erreur pour le téléphone
            'mdp.required'       => 'Le mot de passe est obligatoire.',
            'mdp.confirmed'      => 'La confirmation du mot de passe ne correspond pas.',
            'mdp.min'            => 'Le mot de passe doit contenir au moins 8 caractères.',
            'mdp.regex'          => 'Le mot de passe doit contenir au moins une majuscule, une minuscule, un chiffre et un caractère spécial.',
        ]);

        // Création de l'utilisateur avec rôle par défaut "user"
        $user = User::create([
            'firstname' => $validated['firstname'],
            'name'      => $validated['name'],
            'email'     => $validated['email'],
            'tel'       => $validated['tel'],
            'password'  => Hash::make($validated['mdp']),
            'role'      => 'user',
        ]);

        // Connexion automatique
        session(['user' => $user]);

        return redirect()->route('espace.user')->with('success', 'Inscription réussie !');
    }

    // --------------------------
    // Formulaire de connexion
    // --------------------------
    public function showLoginForm()
    {
        return view('pages.connect');
    }

    // --------------------------
    // Connexion
    // --------------------------
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'mdp'   => 'required'
        ]);

        // Clé spécifique pour l'email dans la session
        $email = $request->email;
        $loginAttemptsKey = 'login_attempts_' . $email; // Utiliser l'email pour identifier les tentatives de connexion

        // Vérification si l'utilisateur a atteint la limite des tentatives
        if ($request->session()->get($loginAttemptsKey, 0) >= 5) {
            return back()->with('error', 'Trop de tentatives. Veuillez réessayer dans quelques minutes.');
        }

        // Recherche de l'utilisateur dans la base de données en utilisant Eloquent
        $user = User::where('email', $request->email)->first(); // Eloquent assure la protection contre l'injection SQL

        if ($user && Hash::check($request->mdp, $user->password)) {
            // Réinitialiser les tentatives après une connexion réussie
            $request->session()->forget($loginAttemptsKey);

            // Stocker l'utilisateur dans la session
            session(['user' => $user]);

            // Rediriger vers l'espace utilisateur
            return redirect()->route('espace.user')->with('success', 'Connexion réussie !');
        }

        // Incrémenter les tentatives échouées pour l'email actuel
        $attempts = $request->session()->get($loginAttemptsKey, 0) + 1;
        $request->session()->put($loginAttemptsKey, $attempts);

        // Retourner avec un message d'erreur si la connexion échoue
        return back()->with('error', 'Email ou mot de passe incorrect.');
    }

    // --------------------------
    // Déconnexion
    // --------------------------
    public function logout(Request $request)
    {
        session()->forget('user');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('accueil')->with('success', 'Vous êtes déconnecté(e) avec succès.');
    }

    // --------------------------
    // Espace utilisateur
    // --------------------------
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
