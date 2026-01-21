<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\departement;

class DepartementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departements = [
            ['nom_departement' => 'Direction Générale', 'description' => 'Gestion générale et stratégie de l\'entreprise.'],
            ['nom_departement' => 'Ressources Humaines', 'description' => 'Gestion du personnel et des relations employé-employeur.'],
            ['nom_departement' => 'Finance / Comptabilité', 'description' => 'Gestion des ressources financières et comptabilité.'],
            ['nom_departement' => 'Informatique', 'description' => 'Développement et maintenance des systèmes informatiques.'],
            ['nom_departement' => 'Administration', 'description' => 'Gestion administrative et support général.'],
            ['nom_departement' => 'Production', 'description' => 'Gestion de la production et des opérations.'],
            ['nom_departement' => 'Commercial / Marketing', 'description' => 'Promotion des produits et gestion commerciale.'],
            ['nom_departement' => 'Logistique', 'description' => 'Gestion de la chaîne d\'approvisionnement et logistique.'],
            ['nom_departement' => 'Juridique', 'description' => 'Gestion juridique et conformité légale.'],
        ];

        foreach ($departements as $dept) {
            departement::create($dept);
        }
    }
}
