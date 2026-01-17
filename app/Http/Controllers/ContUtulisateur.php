<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\utilisateur;
use App\Models\role;
use Illuminate\Support\Facades\Hash;

class ContUtulisateur extends Controller
{
    public function views(){
        return view('auth.login');
    }

    public function viewsReg(){
        $roles = role::all();
        return view('auth.register', compact('roles'));
    }

    public function record(Request $request){
        $validated = $request->validate([
            'nom_user' => 'required|string|max:150',
            'prenom_user' => 'required|string|max:150',
            'email' => 'required|email|unique:utilisateur,email',
            'sexe' => 'required|in:Homme,Femme',
            'id_role' => 'required|exists:role,id',
            'password' => 'required|string|min:6|confirmed'
        ]);
        
        utilisateur::create([
            'nom_user'=>$validated['nom_user'],
            'prenom_user'=>$validated['prenom_user'],
            'email'=>$validated['email'],
            'password'=>bcrypt($validated['password']),
            'statut'=>'activer',
            'id_role'=>$validated['id_role']
        ]);
        return redirect('/auth/login')->with('success', 'Enregistrement réussi! Veuillez attendre l\'activation de votre compte.');
    }

    public function login(Request $request){
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        // Trouver l'utilisateur
        $user = utilisateur::where('email', $credentials['email'])->first();

        // Vérifier que l'utilisateur existe et le mot de passe
        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors([
                'email' => 'Les identifiants fournis sont incorrects.'
            ])->onlyInput('email');
        }

        // Vérifier le statut (doit être actif)
        if ($user->statut !== 'activer') {
            return back()->withErrors([
                'email' => 'Votre compte n\'est pas activé. Veuillez contacter un administrateur.'
            ])->onlyInput('email');
        }

        // Mettre à jour le statut à "activer" (en cas de déconnexion précédente)
        $user->update(['statut' => 'activer']);

        // Créer la session
        $request->session()->put('utilisateur_id', $user->id);
        $request->session()->put('utilisateur_email', $user->email);
        $request->session()->put('utilisateur_nom', $user->nom_user . ' ' . $user->prenom_user);
        $request->session()->put('utilisateur_role', $user->id_role);

        return redirect('/dashboard')->with('success', 'Connexion réussie!');
    }

    public function logout(Request $request){
        // Récupérer l'ID de l'utilisateur avant de détruire la session
        $userId = session('utilisateur_id');

        // Mettre à jour le statut à "désactiver"
        if ($userId) {
            utilisateur::find($userId)->update(['statut' => 'désactiver']);
        }

        // Détruire la session
        $request->session()->flush();
        return redirect('/auth/login')->with('success', 'Déconnexion réussie!');
    }

    public function dashboard(){
        if (!session()->has('utilisateur_id')) {
            return redirect('/auth/login');
        }

        return view('dashboard.index');
    }
}

