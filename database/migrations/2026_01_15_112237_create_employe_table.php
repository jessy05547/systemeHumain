<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('employe', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 100);
            $table->string('prenom', 100);
            $table->date('date_naissance');
            $table->string('sexe', 20);
            $table->string('adresse', 200);
            $table->string('email', 150)->unique();
            $table->unsignedInteger('telephone')->unique();
            $table->unsignedInteger('matricule')->unique();
            $table->date('date_embauche');
            $table->foreignId('id_post')
                ->constrained('post')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('id_departement')
                ->constrained('departement')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('id_utilisateur')
                ->constrained('utilisateur')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
                
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employe');
    }
};
