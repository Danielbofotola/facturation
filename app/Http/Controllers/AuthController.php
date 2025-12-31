<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash};
use App\Models\User;


class AuthController extends Controller
{
    // Afficher le formulaire de connexion
    public function showLogin() {

        return view('auth.login');
    }

    // Gérer la tentative de connexion
   public function login(Request $request) {
    // 1. Validation des champs
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    // 2. Tentative de connexion
    if (Auth::attempt($credentials)) {
        // Succès : on génère la session pour éviter les attaques de fixation
        $request->session()->regenerate();

        // Redirection vers le tableau de bord (nom de route : admin.admin)
        return redirect()->intended(route('admin.admin'));
    }

    // 3. Échec : on renvoie vers le formulaire avec une erreur
    return back()->withErrors([
        'email' => 'Les identifiants ne correspondent pas à nos enregistrements.',
    ])->onlyInput('email'); // Garde l'email affiché pour le confort de l'utilisateur
}

    // Déconnexion
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
