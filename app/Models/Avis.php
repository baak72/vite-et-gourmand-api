<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Avis extends Model
{
    protected $table = 'avis';
    protected $primaryKey = 'avis_id';
    
    protected $fillable = [
        'note', 
        'description', 
        'statut', 
        'utilisateur_id', 
        'numero_commande'
    ];
}