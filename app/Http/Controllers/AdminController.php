<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Commande;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // --- 1. COMMANDES ---
    
    // Récupération de toutes les commandes (avec infos Menus ET Clients) + Filtre
    public function getAllCommandes(Request $request)
    {
        $query = Commande::join('menus', 'commandes.menu_id', '=', 'menus.id')
            ->join('utilisateurs', 'commandes.utilisateur_id', '=', 'utilisateurs.utilisateur_id')
            ->select(
                'commandes.*', 
                'menus.nom_menu', 
                'utilisateurs.nom', 
                'utilisateurs.prenom', 
                'utilisateurs.email', 
                'utilisateurs.telephone'
            );

        // Si un filtre est activé (ex: "en attente", "validé", "refusé"), on ajoute une condition à la requête
        if ($request->has('statut') && $request->statut !== 'all') {
            $query->where('commandes.statut', $request->statut);
        }

        $commandes = $query->orderBy('date_commande', 'desc')->get();
            
        return response()->json($commandes);
    }

    // Modification du statut d'une commande
    public function updateOrderStatus(Request $request, $id)
    {
        $commande = Commande::findOrFail($id);
        $commande->statut = $request->statut;
        
        // Optionnel : Sauvegarder le motif si c'est un refus
        $commande->save();

        return response()->json(['message' => 'Statut mis à jour avec succès']);
    }

    // --- 2. EMPLOYÉS ---

    public function getEmployes()
    {
        // On récupère uniquement les Admins (1) et Employés (2)
        $employes = Utilisateur::whereIn('role_id', [1, 2])->get();
        return response()->json($employes);
    }

    public function storeEmploye(Request $request)
    {
        $employe = Utilisateur::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => 2, // 2 = Employé par défaut
            'est_actif' => true,
        ]);

        return response()->json(['message' => 'Employé créé', 'employe' => $employe], 201);
    }

    public function toggleEmployeStatus(Request $request, $id)
    {
        $employe = Utilisateur::findOrFail($id);
        $employe->est_actif = $request->est_actif;
        $employe->save();

        return response()->json(['message' => 'Statut mis à jour']);
    }

    public function destroyEmploye($id)
    {
        $employe = Utilisateur::findOrFail($id);
        $employe->delete();

        return response()->json(['message' => 'Employé supprimé']);
    }
}