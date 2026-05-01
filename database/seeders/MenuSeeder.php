<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu; // Très important !

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // Menu 1
        Menu::create([
            'nom_menu' => 'Festin de Noël',
            'description' => 'Un repas chaleureux avec poulet rôti aux morilles, marrons glacés et une bûche traditionnelle au praliné croustillant.',
            'prix_par_personne' => 45.00,
            'image' => '/images/Poulet Rôti.webp',
            'theme_id' => 1,
            'regime_id' => null,
        ]);

        // Menu 2
        Menu::create([
            'nom_menu' => 'Douceur Végétale',
            'description' => 'Une explosion végétale : lasagnes fondantes aux légumes, ricotta onctueuse et gratin doré.',
            'prix_par_personne' => 35.00,
            'image' => '/images/Lasagnes végétariennes.webp',
            'theme_id' => 3,
            'regime_id' => 1,
        ]);

        // Menu 3
        Menu::create([
            'nom_menu' => 'Pâques Tradition',
            'description' => 'L\'incontournable agneau confit de 7 heures, petits pois à la française, et nid de Pâques gourmand au chocolat noir.',
            'prix_par_personne' => 50.00,
            'image' => '/images/Gigot d’Agneau.webp',
            'theme_id' => 2,
            'regime_id' => 2,
        ]);
    }
}