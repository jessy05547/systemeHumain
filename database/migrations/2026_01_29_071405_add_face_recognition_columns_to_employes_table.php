<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('employe', function (Blueprint $table) {
            // Photo de référence
            $table->string('photo_path', 255)->after('telephone');
            
            // Empreinte faciale (stockage binaire)
            $table->binary('face_encoding')->nullable()->after('photo_path');
            
            // Activation de la reconnaissance faciale
            $table->boolean('face_active')->default(false)->after('face_encoding');
            
            // Version de l'IA utilisée
            $table->string('face_version', 50)->nullable()->after('face_active');
            
            // Hash de sécurité
            $table->string('face_hash', 64)->nullable()->after('face_version');
            
            // Date d'enrôlement
            $table->timestamp('face_enrolled_at')->nullable()->after('face_hash');
            
            // Utilisateur ayant effectué l'enrôlement
            $table->foreignId('face_enrolled_by')->nullable()->after('face_enrolled_at')
                  ->constrained('users')->nullOnDelete();
            // Si votre table utilisateurs s'appelle différemment, ajustez :
            // ->constrained('utilisateurs')->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('employe', function (Blueprint $table) {
            $table->dropForeign(['face_enrolled_by']);
            $table->dropColumn([
                'photo_path',
                'face_encoding',
                'face_active',
                'face_version',
                'face_hash',
                'face_enrolled_at',
                'face_enrolled_by'
            ]);
        });
    }
};