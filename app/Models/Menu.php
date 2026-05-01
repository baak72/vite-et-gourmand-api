<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom_menu',
        'description',
        'nombre_personne_minimum',
        'prix_par_personne',
        'image',
        'conditions',
        'theme_id',
        'regime_id',
        'quantite_restante'
    ];
}