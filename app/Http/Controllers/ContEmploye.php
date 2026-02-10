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
    // public function storeEmploye(Request $request)
    // {
        
    // }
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
    $photoPath = $request->file('photo')->store('photos_employes', 'app/public');

    // Créer l'employé sans encore les colonnes face_...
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
        'photo_path' => $photoPath,
        'face_active' => 0, // par défaut
    ]);

    // Envoyer la photo au serveur IA
    ########

    $photoFullPath = storage_path('app/public/' . $photoPath);
    try {
        $response = Http::attach(
            'photo', file_get_contents($photoFullPath), basename($photoFullPath)
        )->post('http://127.0.0.1:8001/api/enroll-face', [
            'employe_id' => $employe->id,
        ]);

        if ($response->successful()) {
            $data = $response->json();
            // Mettre à jour les colonnes face_...
            $employe->update([
                'face_encoding' => base64_decode($data['face_encoding'] ?? ''), // blob
                'face_active' => 1,
                'face_version' => $data['face_version'] ?? null,
                'face_hash' => $data['face_hash'] ?? null,
                'face_enrolled_at' => now(),
                'face_enrolled_by' => session('utilisateur_id'),
            ]);
        } else {
            // Log si l'IA renvoie une erreur
            Log::error("Erreur serveur IA pour employé {$employe->id}: " . $response->body());
        }
    } catch (\Exception $e) {
        Log::error("Impossible de contacter le serveur IA: " . $e->getMessage());
    }

    return redirect()->route('employe.liste')->with('success', 'Employé ajouté et photo envoyée au serveur IA.');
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
    public function scanner(){
        return view('presence.scanner');
    }

    public function savePhoto(Request $request)
    {
        if (!session()->has('utilisateur_id')) {
            return response()->json(['error' => 'Non autorisé'], 401);
        }

        // Validation du fichier image
        $validated = $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // Stocker la photo
        $photoPath = $request->file('photo')->store('photos_employes', 'public');

        return response()->json([
            'success' => true,
            'photo_path' => $photoPath
        ]);
    }
    
}