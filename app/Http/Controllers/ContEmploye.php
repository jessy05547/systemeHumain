<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employe;
use App\Models\departement;
use App\Models\post;
use App\Models\role;

class ContEmploye extends Controller
{
    public function viewEmployeForm()
    {
        $departements = departement::all();
        $postes = post::all();
        $roles = role::all();

        return view('employe.ajout', [
            'departements' => $departements,
            'postes' => $postes,
            'roles' => $roles
        ]);
    }

    public function viewEmployeList()
    {
        $employes = Employe::with('departement', 'poste')->get();
        return view('employe.liste', ['employes' => $employes]);
    }

    public function storeEmploye(Request $request)
    {
        $employe = new Employe();
        $employe->nom = $request->input('nom_employe');
        $employe->prenom = $request->input('prenom_employe');
        $employe->date_naissance = $request->input('date_naissance');
        $employe->sexe = $request->input('sexe');
        $employe->adresse = $request->input('adresse');
        $employe->email = $request->input('email');
        $employe->telephone = $request->input('telephone');
        $employe->matricule = $request->input('matricule');
        $employe->date_embauche = $request->input('date_embauche');
        $employe->id_post = $request->input('id_poste');
        $employe->id_departement = $request->input('id_departement');

        $employe->save();

        return redirect()->back()->with('success', 'Employé ajouté avec succès!');
    }
}
