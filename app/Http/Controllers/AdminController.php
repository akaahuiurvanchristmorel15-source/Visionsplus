<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Afficher la liste des utilisateurs
     */
    public function index() // ✅ 'public' en minuscules
    {
        // On récupère tous les utilisateurs sauf les admins
        $users = User::where('role', 'user')->orderBy('created_at', 'desc')->get();
        
        return view('admin.users', compact('users'));
    }

    /**
     * Modifier les crédits d'un utilisateur
     */
    public function updateCredits(Request $request, User $user) // ✅ 'public' en minuscules
    {
        $request->validate([
            'credits' => 'required|integer|min:0',
        ]);

        $user->update([
            'credits' => $request->credits
        ]);

        return redirect()->back()->with('success', "Crédits mis à jour avec succès pour {$user->name}.");
    }

    /**
     * Activer ou désactiver un utilisateur
     */
    public function toggleStatus(User $user) // ✅ 'public' en minuscules
    {
        $user->update([
            'is_active' => !$user->is_active
        ]);

        $status = $user->is_active ? 'activé' : 'désactivé';

        return redirect()->back()->with('success', "Le compte de {$user->name} a été {$status}.");
    }

    /**
     * Supprimer un utilisateur
     */
    public function deleteUser(User $user)
    {
        $userName = $user->name;
        $user->delete();

        return redirect()->back()->with('success', "L'utilisateur {$userName} a été supprimé avec succès.");
    }
}