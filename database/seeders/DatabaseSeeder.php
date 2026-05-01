<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // 1. Les Rôles
        DB::table('roles')->insert([
            ['libelle' => 'Administrateur', 'created_at' => $now, 'updated_at' => $now],
            ['libelle' => 'Employe', 'created_at' => $now, 'updated_at' => $now],
            ['libelle' => 'Utilisateur', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 2. Les Thèmes
        DB::table('themes')->insert([
            ['libelle' => 'Noel', 'created_at' => $now, 'updated_at' => $now],
            ['libelle' => 'Paques', 'created_at' => $now, 'updated_at' => $now],
            ['libelle' => 'Classique', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 3. Les Régimes
        DB::table('regimes')->insert([
            ['libelle' => 'Vegetarien', 'created_at' => $now, 'updated_at' => $now],
            ['libelle' => 'Vegan', 'created_at' => $now, 'updated_at' => $now],
            ['libelle' => 'Sans Gluten', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 4. Les Allergènes
        DB::table('allergenes')->insert([
            ['libelle' => 'Gluten', 'created_at' => $now, 'updated_at' => $now],
            ['libelle' => 'Noix', 'created_at' => $now, 'updated_at' => $now],
            ['libelle' => 'Lait', 'created_at' => $now, 'updated_at' => $now],
            ['libelle' => 'Soja', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 5. Les Horaires
        DB::table('horaires')->insert([
            ['jour' => 'Lundi', 'heure_ouverture' => '09:00', 'heure_fermeture' => '18:00', 'created_at' => $now, 'updated_at' => $now],
            ['jour' => 'Mardi', 'heure_ouverture' => '09:00', 'heure_fermeture' => '18:00', 'created_at' => $now, 'updated_at' => $now],
            ['jour' => 'Mercredi', 'heure_ouverture' => '09:00', 'heure_fermeture' => '18:00', 'created_at' => $now, 'updated_at' => $now],
            ['jour' => 'Jeudi', 'heure_ouverture' => '09:00', 'heure_fermeture' => '18:00', 'created_at' => $now, 'updated_at' => $now],
            ['jour' => 'Vendredi', 'heure_ouverture' => '09:00', 'heure_fermeture' => '18:00', 'created_at' => $now, 'updated_at' => $now],
            ['jour' => 'Samedi', 'heure_ouverture' => '10:00', 'heure_fermeture' => '16:00', 'created_at' => $now, 'updated_at' => $now],
            ['jour' => 'Dimanche', 'heure_ouverture' => 'Fermé', 'heure_fermeture' => 'Fermé', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 6. Les Plats
        DB::table('plats')->insert([
            ['libelle' => 'Soupe de saison', 'description' => 'Une délicieuse soupe de légumes frais', 'photo_url' => 'url_de_la_photo', 'created_at' => $now, 'updated_at' => $now],
            ['libelle' => 'Boeuf Bourguignon', 'description' => 'Plat traditionnel mijoté au vin rouge', 'photo_url' => 'url_de_la_photo', 'created_at' => $now, 'updated_at' => $now],
            ['libelle' => 'Tarte Tatin', 'description' => 'Une tarte aux pommes renversée', 'photo_url' => 'url_de_la_photo', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 7. Les Utilisateurs
        DB::table('utilisateurs')->insert([
            [
                'nom' => 'Dupont', 'prenom' => 'Jean', 'email' => 'jean.dupont@example.com', 
                'password' => Hash::make('admin1234'),
                'telephone' => '0123456789', 'adresse_postale' => '1 rue de Paris', 'ville' => 'Paris', 'pays' => 'France', 
                'est_actif' => true, 'role_id' => 1, 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'nom' => 'Martin', 'prenom' => 'Sophie', 'email' => 'sophie.martin@example.com', 
                'password' => Hash::make('employe1234'), 
                'telephone' => '0123456789', 'adresse_postale' => '2 avenue de Lyon', 'ville' => 'Lyon', 'pays' => 'France', 
                'est_actif' => true, 'role_id' => 2, 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'nom' => 'Durand', 'prenom' => 'Pierre', 'email' => 'pierre.durand@example.com', 
                'password' => Hash::make('client1234'), 
                'telephone' => '0123456789', 'adresse_postale' => '3 boulevard de Marseille', 'ville' => 'Marseille', 'pays' => 'France', 
                'est_actif' => true, 'role_id' => 3, 'created_at' => $now, 'updated_at' => $now
            ]
        ]);

        // 8. Les Menus
        DB::table('menus')->insert([
            [
                'nom_menu' => 'Menu de Noel', 'description' => 'Menu festif pour célébrer la magie de Noël', 'prix_par_personne' => 50.00, 
                'nombre_personne_minimum' => 4, 'quantite_restante' => 20, 'conditions' => 'Réservation 1 mois en avance obligatoire', 
                'regime_id' => 3, 'theme_id' => 1, 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'nom_menu' => 'Menu Classique Végétarien', 'description' => 'Un délicieux repas végétarien de saison', 'prix_par_personne' => 35.00, 
                'nombre_personne_minimum' => 2, 'quantite_restante' => 50, 'conditions' => 'Disponible seulement sur demande', 
                'regime_id' => 1, 'theme_id' => 3, 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'nom_menu' => 'Le Festin de Pâques', 'description' => 'Gigot d’Agneau Rôti aux Herbes, Pommes de Terre Fondantes', 'prix_par_personne' => 45.00, 
                'nombre_personne_minimum' => 4, 'quantite_restante' => 20, 'conditions' => 'Disponible uniquement en Avril', 
                'regime_id' => 3, 'theme_id' => 2, 'created_at' => $now, 'updated_at' => $now
            ],
        ]);

        // 9. Jointures Plats/Menus (Propose)
        DB::table('propose')->insert([
            ['menu_id' => 1, 'plat_id' => 1],
            ['menu_id' => 1, 'plat_id' => 2],
            ['menu_id' => 2, 'plat_id' => 1],
            ['menu_id' => 2, 'plat_id' => 3],
            ['menu_id' => 3, 'plat_id' => 2], 
            ['menu_id' => 3, 'plat_id' => 3],
        ]);

        // 10. Jointures Allergènes/Plats (Contient)
        DB::table('contient')->insert([
            ['plat_id' => 2, 'allergene_id' => 1],
            ['plat_id' => 3, 'allergene_id' => 1],
            ['plat_id' => 3, 'allergene_id' => 3],
        ]);
    }
}