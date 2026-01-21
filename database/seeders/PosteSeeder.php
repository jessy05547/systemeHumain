<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\post;

class PosteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $postes = [
            // Direction
            ['libelle_post' => 'Directeur / Gérant', 'salaire_base' => 2250000, 'id_departement' => 1],
            ['libelle_post' => 'Directeur adjoint', 'salaire_base' => 1500000, 'id_departement' => 1],
            ['libelle_post' => 'Secrétaire de direction', 'salaire_base' => 800000, 'id_departement' => 1],
            
            // Ressources Humaines
            ['libelle_post' => 'Responsable RH', 'salaire_base' => 1400000, 'id_departement' => 2],
            ['libelle_post' => 'Gestionnaire RH', 'salaire_base' => 950000, 'id_departement' => 2],
            ['libelle_post' => 'Assistant RH', 'salaire_base' => 625000, 'id_departement' => 2],
            ['libelle_post' => 'Chargé de paie', 'salaire_base' => 800000, 'id_departement' => 2],
            
            // Finance & Comptabilité
            ['libelle_post' => 'Chef comptable', 'salaire_base' => 1400000, 'id_departement' => 3],
            ['libelle_post' => 'Comptable', 'salaire_base' => 900000, 'id_departement' => 3],
            ['libelle_post' => 'Aide-comptable', 'salaire_base' => 550000, 'id_departement' => 3],
            ['libelle_post' => 'Caissier', 'salaire_base' => 525000, 'id_departement' => 3],
            
            // Administration
            ['libelle_post' => 'Responsable administratif', 'salaire_base' => 1100000, 'id_departement' => 5],
            ['libelle_post' => 'Agent administratif', 'salaire_base' => 550000, 'id_departement' => 5],
            ['libelle_post' => 'Secrétaire', 'salaire_base' => 600000, 'id_departement' => 5],
            ['libelle_post' => 'Agent d\'accueil', 'salaire_base' => 525000, 'id_departement' => 5],
            
            // Informatique
            ['libelle_post' => 'Responsable IT', 'salaire_base' => 1600000, 'id_departement' => 4],
            ['libelle_post' => 'Développeur', 'salaire_base' => 1150000, 'id_departement' => 4],
            ['libelle_post' => 'Technicien informatique', 'salaire_base' => 700000, 'id_departement' => 4],
            ['libelle_post' => 'Support IT', 'salaire_base' => 600000, 'id_departement' => 4],
            
            // Commercial & Marketing
            ['libelle_post' => 'Responsable commercial', 'salaire_base' => 1200000, 'id_departement' => 7],
            ['libelle_post' => 'Commercial / Vendeur', 'salaire_base' => 550000, 'id_departement' => 7],
            ['libelle_post' => 'Chargé de clientèle', 'salaire_base' => 625000, 'id_departement' => 7],
            ['libelle_post' => 'Community manager', 'salaire_base' => 700000, 'id_departement' => 7],
            
            // Production
            ['libelle_post' => 'Chef d\'équipe', 'salaire_base' => 950000, 'id_departement' => 6],
            ['libelle_post' => 'Technicien', 'salaire_base' => 700000, 'id_departement' => 6],
            
            // Logistique
            ['libelle_post' => 'Magasinier', 'salaire_base' => 525000, 'id_departement' => 8],
            ['libelle_post' => 'Chauffeur', 'salaire_base' => 550000, 'id_departement' => 8],
            
            // Sécurité & Support
            ['libelle_post' => 'Agent de sécurité', 'salaire_base' => 450000, 'id_departement' => 5],
            ['libelle_post' => 'Agent de nettoyage', 'salaire_base' => 375000, 'id_departement' => 5],
        ];

        foreach ($postes as $poste) {
            post::create($poste);
        }
    }
}
