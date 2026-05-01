<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    protected $table = 'commandes';
    protected $primaryKey = 'numero_commande';

    protected $fillable = [
        'date_commande', 'date_prestation', 'heure_livraison', 
        'lieu_livraison', 'prix_menu', 'nombre_personne', 
        'prix_livraison', 'statut', 'pret_materiel', 
        'restitution_materiel', 'utilisateur_id', 'menu_id'
    ];
}