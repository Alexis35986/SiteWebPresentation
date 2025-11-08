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

// --------------------------
// Pages publiques
// --------------------------
Route::get('/', [HomeController::class, 'index'])->name('accueil');

Route::get('/about', function () {
    return view('pages.propo');
})->name('about');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

Route::get('/commencer', function () {
    return view('pages.commencer');
})->name('commencer');

Route::get('/connect', function () {
    return view('pages.connect');
})->name('connect');

Route::get('/inscription', function () {
    return view('pages.inscription');
})->name('inscription');

// --------------------------
// Authentification (session manuelle)
// --------------------------

// Enregistrement d'un nouvel utilisateur
Route::post('/enregistrer', [UserController::class, 'store'])->name('users.store');

// Connexion
Route::post('/connect', [UserController::class, 'login'])->name('users.login');

// Déconnexion
Route::get('/logout', [UserController::class, 'logout'])->name('users.logout');

// Espace utilisateur
Route::get('/espaceUser', [UserController::class, 'espaceUser'])->name('espace.user');
Route::put('/espaceUser', [UserController::class, 'update'])->name('users.update');

// --------------------------
// Réinitialisation du mot de passe
// --------------------------
Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');

// --------------------------
// Rendez-vous (session manuelle)
// --------------------------
Route::get('/rdv', [RdvController::class, 'index'])->name('rdv');
Route::post('/rdv', [RdvController::class, 'store'])->name('rdv.store');
Route::get('/vos-rdv', [RdvController::class, 'vosRdv'])->name('rdv.vos');

Route::delete('/rdv/annuler/{id}', [RdvController::class, 'annuler'])->name('rdv.annuler');
Route::delete('/mon-espace/supprimer', [UserController::class, 'destroy'])->name('users.destroy');
Route::put('/rendezvous/{id}/reprogrammer', [RdvController::class, 'reprogrammer'])->name('rdv.reprogrammer');

Route::get('/rendezvous/disponibilites', [RdvController::class, 'disponibilites']);
Route::get('/rendezvous/check-dispo', [RdvController::class, 'checkDispo']);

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
// Page d'administration
Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');

// Gestion des utilisateurs
Route::post('/admin/users/{id}/delete', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
Route::put('/admin/users/{id}/role', [AdminController::class, 'updateUserRole'])->name('admin.users.updateRole');

// Gestion des RDV
Route::post('/admin/rdv/{id}/approve', [AdminController::class, 'approveRdv'])->name('admin.rdv.approve'); // Approuver RDV
Route::post('/admin/rdv/{id}/disapprove', [AdminController::class, 'disapproveRdv'])->name('admin.rdv.disapprove'); // Désapprouver RDV
Route::post('/admin/rdv/{id}/delete', [AdminController::class, 'deleteRdv'])->name('admin.rdv.delete');

// Modifier la date d’un RDV
Route::put('/admin/rdv/{id}/update-date', [AdminController::class, 'updateDateRdv'])->name('admin.rdv.updateDate'); 

// Modifier l'heure d’un RDV
Route::put('/admin/rdv/{id}/update-heure', [AdminController::class, 'updateHeureRdv'])->name('admin.rdv.updateHeure');


Route::get('/login', function () {
    return view('pages.connect');
})->name('login');

Route::post('/login', [UserController::class, 'login'])
    ->middleware('throttle:5,1')  // Limite à 5 tentatives par minute pour la connexion
    ->name('users.login');