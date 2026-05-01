<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Hash; 

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Le compte Client
        Utilisateur::create([
            'nom' => 'Dupont',
            'prenom' => 'Jean',
            'email' => 'jean.dupont@example.com',
            'telephone' => '0612345678',
            'password' => Hash::make('admin1234'), 
            'role_id' => 3, // 3 = Client
            'adresse_postale' => '10 Rue de la Gastronomie',
            'ville' => 'Bordeaux',
            'pays' => 'France',
            'est_actif' => true,
        ]);

        // 2. Le compte Administrateur
        Utilisateur::create([
            'nom' => 'Compte',
            'prenom' => 'Admin',
            'email' => 'admin@viteetgourmand.fr',
            'telephone' => '0600000000',
            'password' => Hash::make('admin1234'),
            'role_id' => 1, // 1 = Admin
            'adresse_postale' => '1 Place de la Mairie',
            'ville' => 'Bordeaux',
            'pays' => 'France',
            'est_actif' => true,
        ]);

        // 3. Le compte Employé
        Utilisateur::create([
            'nom' => 'Compte',
            'prenom' => 'Employé',
            'email' => 'employe@viteetgourmand.fr',
            'telephone' => '0600000000',
            'password' => Hash::make('admin1234'),
            'role_id' => 2, // 2 = Employé
            'adresse_postale' => '5 Avenue des Fourneaux',
            'ville' => 'Bordeaux',
            'pays' => 'France',
            'est_actif' => true,
        ]);
    }
}