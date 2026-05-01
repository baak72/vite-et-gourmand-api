<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Utilisateur extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'utilisateurs';
    protected $primaryKey = 'utilisateur_id';

    protected $fillable = [
        'nom', 'prenom', 'email', 'password', 'telephone', 
        'adresse_postale', 'ville', 'pays', 'est_actif', 'role_id'
    ];

    protected $hidden = [
        'password',
    ];
}