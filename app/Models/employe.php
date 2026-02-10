<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employe extends Model
{
    protected $table = 'employe';
    protected $fillable = [
        'nom',
        'prenom',
        'date_naissance',
        'sexe',
        'adresse',
        'email',
        'telephone',
        'matricule',
        'date_embauche',
        'id_post',
        'id_departement',
        'id_utilisateur',
        // Colonnes reconnaissance faciale
        'photo_path',
        'face_encoding',
        'face_active',
        'face_version',
        'face_hash',
        'face_enrolled_at',
        'face_enrolled_by'
    ];

    protected $casts = [
        'face_active' => 'boolean',
        'face_enrolled_at' => 'datetime',
        'date_naissance' => 'date',
        'date_embauche' => 'date'
    ];

    // Relations
    public function departement()
    {
        return $this->belongsTo(departement::class, 'id_departement');
    }

    public function poste()
    {
        return $this->belongsTo(post::class, 'id_post');
    }

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'id_utilisateur');
    }

    public function enrolledBy()
    {
        return $this->belongsTo(User::class, 'face_enrolled_by');
    }
}