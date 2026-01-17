<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\utilisateur;
use Illuminate\Support\Facades\Hash;

class UtilisateurSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Utilisateur de test - Admin
        utilisateur::create([
            'nom_user' => 'Admin',
            'prenom_user' => 'Test',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'statut' => 'activer',
            'id_role' => 1
        ]);

        // Utilisateur de test - Employé
        utilisateur::create([
            'nom_user' => 'Dupont',
            'prenom_user' => 'Jean',
            'email' => 'jean.dupont@test.com',
            'password' => Hash::make('password123'),
            'statut' => 'activer',
            'id_role' => 5
        ]);
    }
}
