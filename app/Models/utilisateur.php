<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class utilisateur extends Model
{
    use HasFactory;
    protected $table = 'utilisateur';
    protected $fillable = ['nom_user','prenom_user','email','password','statut','id_role'];
    
    /**
     * Les attributs avec leurs valeurs par défaut.
     *
     * @var array
     */
    protected $attributes = [
        'statut' => 'inactive',
    ];
}
