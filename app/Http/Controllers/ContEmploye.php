<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employe;
use App\Models\departement;
use App\Models\post;
use App\Models\role;
use Illuminate\Support\Facades\Hash;
use App\Models\contrat;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ContEmploye extends Controller
{
    public function viewEmployeForm(Request $request)
    {
        // Vérifier si l'utilisateur est connecté
        if (!session()->has('utilisateur_id')) {
            return redirect()->route('login')->with('error', 'Veuillez vous connecter');
        }

        $departements = departement::all();
        $postes = post::all();
        $roles = role::all();

        return view('employe.ajout', [
            'departements' => $departements,
            'postes' => $postes,
            'roles' => $roles
        ]);
    }
    
    public function storeEmploye(Request $request)
{
    if (!session()->has('utilisateur_id')) {
        return redirect()->route('login')->with('error', 'Veuillez vous connecter');
    }

    // Validation des champs
    $validated = $request->validate([
        'nom_employe' => 'required|string|max:100',
        'prenom_employe' => 'required|string|max:100',
        'date_naissance' => 'required|date',
        'email' => 'required|email|unique:employe,email',
        'adresse' => 'required|string|max:200',
        'telephone' => 'required|digits:10|unique:employe,telephone',
        'date_embauche' => 'required|date',
        'sexe' => 'required|in:Homme,Femme',
        'matricule' => 'required|integer|unique:employe,matricule',
        'id_departement' => 'required|exists:departement,id',
        'id_poste' => 'required|exists:post,id',
        'id_role' => 'required|exists:role,id',
        'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // Stocker la photo
    $photoPath = $request->file('photo')->store('photos_employes', 'app/public/photos_employes');

    // Créer l'employé
    $employe = Employe::create([
        'nom' => $validated['nom_employe'],
        'prenom' => $validated['prenom_employe'],
        'date_naissance' => $validated['date_naissance'],
        'email' => $validated['email'],
        'adresse' => $validated['adresse'],
        'telephone' => $validated['telephone'],
        'date_embauche' => $validated['date_embauche'],
        'sexe' => $validated['sexe'],
        'matricule' => $validated['matricule'],
        'id_departement' => $validated['id_departement'],
        'id_post' => $validated['id_poste'],
        'id_utilisateur' => $request->session()->get('utilisateur_id'),
        'photo_path' => $photoPath
    ]);
    return redirect()->route('employe.liste')->with('success', 'Employé ajouté avec succès');
}

    public function viewEmployeList(Request $request)
    {
        // Vérifier si l'utilisateur est connecté
        if (!session()->has('utilisateur_id')) {
            return redirect()->route('login')->with('error', 'Veuillez vous connecter');
        }
        
        $utilisateur_id = $request->session()->get('utilisateur_id');
        
        $employes = Employe::with('departement', 'poste', 'enrolledBy')
            ->where('id_utilisateur', $utilisateur_id)
            ->latest()
            ->get();
        
        return view('employe.liste', ['employes' => $employes]);
    }
}