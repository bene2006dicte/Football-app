<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Joueur extends Model
{
    protected $fillable = [
    'nom',
    'date_naissance',
    'nationalite',
    'poste',
    'numero_maillot',
    'taille',
    'poids',
    'pied_fort',
    'photo',
    'equipe_id',
];

}
