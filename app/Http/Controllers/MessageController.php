<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    // Affiche la liste des messages reçus et envoyés
    public function index()
    {
        if (!session('user')) {
            return redirect()->route('connect')->with('error', 'Vous devez être connecté.');
        }

        $userId = session('user')->id;
        $received = Message::where('receiver_id', $userId)->orderByDesc('created_at')->get();
        $sent = Message::where('sender_id', $userId)->orderByDesc('created_at')->get();

        return view('messages.index', compact('received', 'sent'));
    }

    public function create()
{
    if (!session('user')) {
        return redirect()->route('connect')->with('error', 'Vous devez être connecté.');
    }

    $currentUser = session('user');

    // Si super utilisateur : tous les utilisateurs
    if ($currentUser->role === 'super') {
        $users = User::where('id', '!=', $currentUser->id)->get();
    } else {
        // Sinon : uniquement les super utilisateurs
        $users = User::where('role', 'super')->get();
    }

    return view('messages.create', compact('users'));
}

// Exemple dans le contrôleur (MessageController)

public function store(Request $request)
{
    if (!session('user')) {
        return redirect()->route('connect')->with('error', 'Vous devez être connecté.');
    }

    $currentUser = session('user');

    $request->validate([
        'receiver_id' => 'required|exists:users,id',
        'subject' => 'required|string|max:255',
        'content' => 'required|string',
        'attachment' => 'nullable|file',  // Validation pour l'attachment
    ]);

    // Vérification côté serveur
    $receiver = User::findOrFail($request->receiver_id);

    if ($currentUser->role !== 'super' && $receiver->role !== 'super') {
        return back()->with('error', 'Vous ne pouvez envoyer un message qu’au super utilisateur.');
    }

    // Gérer le téléchargement du fichier
    $attachmentPath = null;
    $originalFilename = null;
    if ($request->hasFile('attachment')) {
        $file = $request->file('attachment');
        $originalFilename = $file->getClientOriginalName();
        $attachmentPath = $file->storeAs('attachments', $originalFilename); // Stockage avec le nom original
    }

    // Création du message
    Message::create([
        'sender_id' => $currentUser->id,
        'receiver_id' => $receiver->id,
        'subject' => $request->subject,
        'content' => $request->content,
        'attachment' => $attachmentPath,
        'original_filename' => $originalFilename, // Sauvegarde du nom original
    ]);

    return redirect()->route('messages.index')->with('success', 'Message envoyé avec succès !');
}

    public function destroy($id)
{
    if (!session('user')) {
        return redirect()->route('connect')->with('error', 'Vous devez être connecté.');
    }

    $userId = session('user')->id;
    $message = Message::findOrFail($id);

    // Vérification si l'utilisateur est soit l'expéditeur, soit le destinataire
    if ($message->sender_id == $userId || $message->receiver_id == $userId) {
        // Ajouter l'ID de l'utilisateur à la liste des utilisateurs qui ont supprimé le message
        $deletedUsers = json_decode($message->deleted_by_user_id, true) ?? [];

        // Vérifier si l'utilisateur n'a pas déjà supprimé le message
        if (!in_array($userId, $deletedUsers)) {
            $deletedUsers[] = $userId;  // Ajouter l'utilisateur à la liste

            // Sauvegarder la nouvelle liste d'utilisateurs qui ont supprimé le message
            $message->deleted_by_user_id = json_encode($deletedUsers);
            $message->save();

            return redirect()->route('messages.index')->with('success', 'Message supprimé pour vous.');
        } else {
            return back()->with('error', 'Ce message a déjà été supprimé par vous.');
        }
    }

    return back()->with('error', 'Action non autorisée.');
}

// Affiche un message spécifique
public function show($id)
{
    if (!session('user')) {
        return redirect()->route('connect')->with('error', 'Vous devez être connecté.');
    }

    $userId = session('user')->id;
    $message = Message::findOrFail($id);

    // Vérification si l'utilisateur est soit l'expéditeur, soit le destinataire
    if ($message->sender_id != $userId && $message->receiver_id != $userId) {
        return back()->with('error', 'Action non autorisée.');
    }

    // Si l'utilisateur est le destinataire, marquer le message comme lu
    if ($message->receiver_id == $userId && !$message->is_read) {
        $message->is_read = true;
        $message->save();
    }

    return view('messages.show', compact('message'));
}

}
