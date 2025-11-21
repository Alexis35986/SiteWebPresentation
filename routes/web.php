<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\RdvController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\AvisController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\StatistiquesController;

/*
|--------------------------------------------------------------------------
| Routes Web
|--------------------------------------------------------------------------
*/

// --------------------------
// Pages publiques
// --------------------------
Route::get('/', [HomeController::class, 'index'])->name('accueil');
Route::view('/about', 'pages.propo')->name('about');
Route::view('/contact', 'pages.contact')->name('contact');
Route::view('/commencer', 'pages.commencer')->name('commencer');
Route::view('/connect', 'pages.connect')->name('connect');
Route::view('/inscription', 'pages.inscription')->name('inscription');

// --------------------------
// Authentification utilisateur
// --------------------------

// 🔹 Étape 1 : Inscription
Route::post('/enregistrer', [UserController::class, 'store'])->name('users.store');

// 🔹 Étape 2 : Affichage du QR code et saisie du code 2FA
Route::get('/enable-2fa', [UserController::class, 'showEnable2faForm'])->name('2fa.enable.form');
Route::post('/enable-2fa', [UserController::class, 'verifyAndEnable2faDuringSignup'])->name('2fa.enable.verify');

// 🔹 Connexion + 2FA
Route::get('/login', [UserController::class, 'showLoginForm'])->name('login');
Route::post('/login', [UserController::class, 'login'])->middleware('throttle:5,1')->name('users.login');
Route::get('/2fa', [UserController::class, 'show2faForm'])->name('2fa.form');
Route::post('/2fa', [UserController::class, 'verify2fa'])->name('2fa.verify');


// Déconnexion
Route::match(['get', 'post'], '/logout', [UserController::class, 'logout'])->name('logout');

// --------------------------
// Espace utilisateur
// --------------------------
Route::get('/espace-user', [UserController::class, 'espaceUser'])->name('espace.user');
Route::put('/espace-user', [UserController::class, 'update'])->name('users.update');
Route::delete('/mon-espace/supprimer', [UserController::class, 'destroy'])->name('users.destroy');

// --------------------------
// Réinitialisation du mot de passe
// --------------------------

// Étape 1 : Demande du lien de réinitialisation
Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

// Étape 2 : Vérification du code 2FA (obligatoire avant reset)
Route::get('/forgot-password/verify-2fa', [ForgotPasswordController::class, 'show2faForm'])->name('password.verify2fa.form');
Route::post('/forgot-password/verify-2fa', [ForgotPasswordController::class, 'verify2fa'])->name('password.verify2fa.verify');

// Étape 3 : Réinitialisation effective du mot de passe
Route::get('/reset-password', [ResetPasswordController::class, 'showResetForm'])->name('password.reset.form');
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');

// --------------------------
// Rendez-vous
// --------------------------
Route::get('/rdv', [RdvController::class, 'index'])->name('rdv');
Route::post('/rdv', [RdvController::class, 'store'])->name('rdv.store');
Route::get('/vos-rdv', [RdvController::class, 'vosRdv'])->name('rdv.vos');
Route::delete('/rdv/annuler/{id}', [RdvController::class, 'annuler'])->name('rdv.annuler');
Route::put('/rendezvous/{id}/reprogrammer', [RdvController::class, 'reprogrammer'])->name('rdv.reprogrammer');
//Route::get('/rendezvous/disponibilites', [RdvController::class, 'disponibilites']);
Route::get('/rendezvous/check-dispo', [RdvController::class, 'checkDispo']);
Route::get('/ajax/disponibilites', [RdvController::class, 'disponibilites'])->name('rdv.dispo');


// --------------------------
// Messages
// --------------------------
Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/nouveau', [MessageController::class, 'create'])->name('messages.create');
Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
Route::get('/messages/{id}', [MessageController::class, 'show'])->name('messages.show');
Route::delete('/messages/{id}', [MessageController::class, 'destroy'])->name('messages.destroy');

// --------------------------
// Avis
// --------------------------
Route::get('/avis', [AvisController::class, 'index'])->name('avis.index');
Route::get('/avis/create', [AvisController::class, 'create'])->name('avis.create');
Route::post('/avis', [AvisController::class, 'store'])->name('avis.store');

// --------------------------
// Admin
// --------------------------
Route::prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');

    // Gestion des utilisateurs
    Route::post('/users/{id}/delete', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    Route::put('/users/{id}/role', [AdminController::class, 'updateUserRole'])->name('admin.users.updateRole');

    // Gestion des rendez-vous
    Route::post('/rdv/{id}/approve', [AdminController::class, 'approveRdv'])->name('admin.rdv.approve');
    Route::post('/rdv/{id}/disapprove', [AdminController::class, 'disapproveRdv'])->name('admin.rdv.disapprove');
    Route::post('/rdv/{id}/delete', [AdminController::class, 'deleteRdv'])->name('admin.rdv.delete');
    Route::put('/rdv/{id}/update-date', [AdminController::class, 'updateDateRdv'])->name('admin.rdv.updateDate');
    Route::put('/rdv/{id}/update-heure', [AdminController::class, 'updateHeureRdv'])->name('admin.rdv.updateHeure');
});

Route::post('/logout', [UserController::class, 'logout'])->name('users.logout');

Route::post('/admin/avis/{id}/delete', [AdminController::class, 'deleteAvis'])->name('admin.avis.delete');


Route::post('/espace-user/2fa/verify', [TwoFactorController::class, 'verifyAndEnable2fa'])
     ->name('2fa.enable.verify');

Route::get('/espace-user/2fa/skip', [TwoFactorController::class, 'skip2fa'])
     ->name('2fa.skip');


Route::post('/espace-user/2fa/disable', [TwoFactorController::class, 'disable2faByUser'])
     ->name('2fa.disable.byuser');

     // Formulaire pour scanner le QR code et entrer le code 2FA
Route::get('/espace-user/2fa/enable', [TwoFactorController::class, 'enable2FAByUserForm'])
     ->name('2fa.enable.byuser');

// Vérification du code saisi par l'utilisateur
Route::post('/espace-user/2fa/enable/verify', [TwoFactorController::class, 'verifyAndEnable2FAByUser'])
     ->name('2fa.enable.verify.byuser');

Route::get('/statistiques', [StatistiquesController::class, 'index'])
     ->name('statistiques');

Route::post('/admin/users/create', [AdminController::class, 'createUser'])
->name('admin.users.create');

// Page du formulaire
Route::get('/admin/users/{id}/reset-password', [AdminController::class, 'showResetPasswordForm'])
    ->name('admin.users.resetPasswordForm');

// Traitement du formulaire
Route::post('/admin/users/{id}/reset-password', [AdminController::class, 'resetPasswordManual'])
    ->name('admin.users.resetPasswordManual');
