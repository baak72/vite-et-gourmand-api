<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Commande;
use App\Models\Menu;

class CommandeController extends Controller
{
    public function mesCommandes(Request $request) {
        $user = $request->user();
        
        $commandes = Commande::where('utilisateur_id', $user->utilisateur_id)
            ->join('menus', 'commandes.menu_id', '=', 'menus.id')
            // Récupération de TOUTES les colonnes de la commande, PLUS la colonne 'nom_menu' des menus
            ->select('commandes.*', 'menus.nom_menu')
            ->orderBy('date_commande', 'desc')
            ->get();
            
        return response()->json($commandes);
    }

    public function store(Request $request)
    {
        try {
            // Identification de l'utilisateur
            $user = $request->user();

            // Récupération du menu
            $menu = Menu::findOrFail($request->menu_id);
            $nbPersonnes = $request->nombre_personne;

            // Calculs
            $prixBase = $menu->prix_par_personne * $nbPersonnes;
            
            $minRequis = $menu->nombre_personne_minimum ?? 2;
            if ($nbPersonnes >= ($minRequis + 5)) {
                $prixBase = $prixBase * 0.90;
            }

            $fraisLivraison = 0;
            if ($request->livraison_ville && !str_contains(strtolower($request->livraison_ville), 'bordeaux')) {
                $fraisLivraison = 5.00;
            }

            // Création de la commande
            $commande = Commande::create([
                'utilisateur_id' => $user->utilisateur_id, 
                'menu_id' => $menu->id ?? $menu->menu_id, 
                'date_commande' => now()->toDateString(),
                'date_prestation' => $request->date_prestation,
                'heure_livraison' => $request->heure_livraison,
                'lieu_livraison' => $request->adresse_livraison,
                'prix_menu' => $prixBase,
                'nombre_personne' => $nbPersonnes,
                'prix_livraison' => $fraisLivraison,
                'statut' => 'en attente',
                'pret_materiel' => $request->pret_materiel ? true : false,
                'restitution_materiel' => false,
            ]);

            return response()->json([
                'message' => 'Commande validée avec succès !',
                'commande' => $commande
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur fatale de Laravel',
                'erreur_exacte' => $e->getMessage(),
                'ligne' => $e->getLine()
            ], 500);
        }
    }
}