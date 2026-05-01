<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function updateProfile(Request $request)
    {
        // Récupération de l'utilisateur qui a fait la demande
        $user = $request->user();

        // Vérification des données reçues
        $request->validate([
            'nom' => 'required|string|min:2',
            'prenom' => 'required|string|min:2',
            'telephone' => 'required|string|min:10',
        ]);

        // Mise à jour des informations dans la base de données
        $user->nom = $request->nom;
        $user->prenom = $request->prenom;
        $user->telephone = $request->telephone;
        $user->save();

        // Renvoie l'utilisateur mis à jour
        return response()->json($user);
    }
}