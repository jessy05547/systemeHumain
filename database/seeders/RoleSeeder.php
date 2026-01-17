<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        role::create(['nom_role' => 'Administrateur']);
        role::create(['nom_role' => 'Manager']);
        role::create(['nom_role' => 'Superviseur']);
        role::create(['nom_role' => 'Responsable RH']);
        // role::create(['nom_role' => 'Employé']);
    }
}
