<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Avis;

class AvisController extends Controller
{
    // --- PARTIE PUBLIQUE ---

    // Récupération des avis uniquement validés pour la page d'accueil
    public function getValidated()
    {
        // Avec le nom du client associé
        $avis = Avis::join('utilisateurs', 'avis.utilisateur_id', '=', 'utilisateurs.utilisateur_id')
            ->select('avis.*', 'utilisateurs.nom', 'utilisateurs.prenom')
            ->where('avis.statut', 'validé')
            ->get();

        // Le compte total est le nombre d'avis récupérés
        $count = $avis->count();

        // On renvoie les deux infos en même temps
        return response()->json([
            'data' => $avis,
            'totalCount' => $count
        ]);
    }

    // --- PARTIE ADMIN ---

    // Récupération des avis uniquementen attente
    public function getPending()
    {
        $avis = Avis::join('utilisateurs', 'avis.utilisateur_id', '=', 'utilisateurs.utilisateur_id')
            ->select('avis.*', 'utilisateurs.nom', 'utilisateurs.prenom')
            ->where('avis.statut', 'en attente')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($avis);
    }

    // Validation de l'avis pour qu'il s'affiche sur le site
    public function valider($id)
    {
        $avis = Avis::findOrFail($id);
        $avis->statut = 'validé';
        $avis->save();

        return response()->json(['message' => 'Avis validé avec succès']);
    }

    // Refuser/Supprimer un avis
    public function destroy($id)
    {
        $avis = Avis::findOrFail($id);
        $avis->delete();

        return response()->json(['message' => 'Avis supprimé avec succès']);
    }

    // --- PARTIE CLIENT ---

    // Enregistrer un nouvel avis
    public function store(Request $request)
    {
        // Validation des données
        $request->validate([
            'numero_commande' => 'required|exists:commandes,numero_commande',
            'note' => 'required|integer|min:1|max:5',
            'description' => 'nullable|string',
        ]);

        // Vérification de sécurité
        $commande = \App\Models\Commande::where('numero_commande', $request->numero_commande)->firstOrFail();
        
        // Vérification que la commande appartient bien à l'utilisateur qui essaie de laisser l'avis
        if ($commande->utilisateur_id !== auth()->id()) {
            return response()->json(['message' => 'Action non autorisée'], 403);
        }

        // Création de l'avis
        $avis = Avis::create([
            'utilisateur_id' => auth()->id(),
            'numero_commande' => $request->numero_commande,
            'note' => $request->note,
            'description' => $request->description,
            'statut' => 'en attente' // L'avis doit être modéré avant d'être public
        ]);

        return response()->json(['message' => 'Merci ! Votre avis est en cours de modération.'], 201);
    }
}