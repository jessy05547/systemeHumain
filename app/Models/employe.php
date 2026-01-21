<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class employe extends Model
{
    use HasFactory;
    protected $table = 'employe';
    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'date_naissance',
        'sexe',
        'adresse',
        'telephone',
        'matricule',
        'date_embauche',
        'id_departement',
        'id_post'
    ];

    /**
     * Relation avec le département
     */
    public function departement()
    {
        return $this->belongsTo(departement::class, 'id_departement');
    }

    /**
     * Relation avec le poste
     */
    public function poste()
    {
        return $this->belongsTo(post::class, 'id_post');
    }
}
