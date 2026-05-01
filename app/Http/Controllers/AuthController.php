<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // Création d'un nouveau compte client
    public function register(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|min:2',
            'prenom' => 'required|string|min:2',
            'telephone' => 'required|string|min:10',
            'email' => 'required|string|email|max:255|unique:utilisateurs,email', 
            'password' => 'required|string|min:10|confirmed',
        ]);

        $user = \App\Models\Utilisateur::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'telephone' => $request->telephone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => 3, 
            'est_actif' => true
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token
        ], 201);
    }

    // Connexion d'un utilisateur en RAW SQL
    public function login(Request $request)
    {
        // 1. Recherche de l'utilisateur
        $sql = "SELECT * FROM utilisateurs WHERE email = ? LIMIT 1";
        $resultats = DB::select($sql, [$request->email]);

        // Récupération du premier résultat s'il existe
        $userData = !empty($resultats) ? $resultats[0] : null;

        // 2. Vérification globale
        if (!$userData || !Hash::check($request->password, $userData->password)) {
            return response()->json([
                'message' => "Adresse email ou mot de passe incorrect."
            ], 401);
        }

        // 3. Récupération du modèle pour générer le token
        $user = Utilisateur::find($userData->utilisateur_id);
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Connexion réussie',
            'user' => $user,
            'token' => $token
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Déconnecté avec succès'
        ]);
    }
}