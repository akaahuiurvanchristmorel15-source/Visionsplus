<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Affiche le formulaire de login
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Traite la soumission du formulaire de login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // 🔒 SÉCURITÉ : Vérifier si l'administrateur a désactivé ce compte
            if (!$user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()
                    ->withErrors(['email' => 'Votre compte a été désactivé par un administrateur.'])
                    ->onlyInput('email');
            }

            $request->session()->regenerate();

            // 👑 REDIRECTION : Utilisation du nom exact défini dans les routes web.php
            if ($user->role === 'admin') {
                return redirect()->route('admin.users.index')->with('success', 'Bienvenue sur le panel d\'administration !');
            }

            return redirect()->intended('game')->with('success', 'Connecté avec succès!');
        }

        return back()
            ->withErrors(['email' => 'Les identifiants sont invalides.'])
            ->onlyInput('email');
    }

    /**
     * Affiche le formulaire de register
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Traite la soumission du formulaire de register
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user', 
            'credits' => 10,  
            'is_active' => true,
        ]);

        Auth::login($user);

        return redirect()->intended('game')->with('success', 'Inscription réussie!');
    }

    /**
     * Déconnecte l'utilisateur
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Déconnecté avec succès!');
    }
}