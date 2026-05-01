<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// --- ROUTES PUBLIQUES ---
// Route permettant à un visiteur de créer un compte client
Route::post('/register', [App\Http\Controllers\AuthController::class, 'register']);
// Route pour se connecter
Route::post('/login', [AuthController::class, 'login']);
// Route pour afficher les menus
Route::get('/menus', [App\Http\Controllers\MenuController::class, 'index']);
// Route pour afficher les détails d'un menu
Route::get('/menus/{id}', [App\Http\Controllers\MenuController::class, 'show']);
// Route pour afficher les avis validés sur la page d'accueil
Route::get('/avis', [App\Http\Controllers\AvisController::class, 'getValidated']);
// Route pour recevoir les messages du formulaire de contact
Route::post('/contact', [App\Http\Controllers\ContactController::class, 'store']);

// --- ROUTES PROTÉGÉES ---
Route::middleware('auth:sanctum')->group(function () {

    // --- 1. GESTION DU PROFIL (Employés & Admins) ---
    // Route pour se déconnecter
    Route::post('/logout', [AuthController::class, 'logout']);
    // Route pour récupérer le profil de l'utilisateur actuellement connecté
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    // Route pour mettre à jour le profil
    Route::put('/profil', [App\Http\Controllers\UserController::class, 'updateProfile']);

    // --- 2. GESTION DES COMMANDES (Employés & Admins) ---
    // Route pour récupérer la liste de toutes les commandes (avec les infos du client et du menu) pour le tableau de bord
    Route::get('/admin/commandes', [App\Http\Controllers\AdminController::class, 'getAllCommandes']);
    // Route pour mettre à jour uniquement le statut d'une commande spécifique grâce à son {id} (ex: passe de "en attente" à "validé")
    Route::patch('/admin/commandes/{id}/status', [App\Http\Controllers\AdminController::class, 'updateOrderStatus']);
    // Route pour enregistrer une commande
    Route::post('/commandes', [App\Http\Controllers\CommandeController::class, 'store']);
    // Route pour récupérer les commandes de l'utilisateur actuellement connecté
    Route::get('/mes-commandes', [App\Http\Controllers\CommandeController::class, 'mesCommandes']);
    
    // 3. GESTION DU PERSONNEL (Employés & Admins)
    // Route pour afficher la liste de tous les membres de l'équipe (ceux qui ont un role_id 1 ou 2)
    Route::get('/admin/employes', [App\Http\Controllers\AdminController::class, 'getEmployes']);
    // Route pour créer un nouveau compte employé dans la base de données
    Route::post('/admin/employes', [App\Http\Controllers\AdminController::class, 'storeEmploye']);
    // Route pour activer ou désactiver l'accès d'un employé
    Route::patch('/admin/employes/{id}/toggle-status', [App\Http\Controllers\AdminController::class, 'toggleEmployeStatus']);
    // Route pour supprimer définitivement un employé de la base de données
    Route::delete('/admin/employes/{id}', [App\Http\Controllers\AdminController::class, 'destroyEmploye']);

    // --- 4. GESTION DES MENUS (Employés & Admins) ---
    // Route pour créer et sauvegarder un tout nouveau menu dans la base de données.
    Route::post('/admin/menus', [App\Http\Controllers\MenuController::class, 'store']);
    // Route pour écraser et mettre à jour les informations d'un menu existant (nouveau prix, nouvelle photo, etc.) grâce à son {id}.
    Route::put('/admin/menus/{id}', [App\Http\Controllers\MenuController::class, 'update']);
    // Route pour supprimer définitivement un menu de la carte du restaurant grâce à son {id}.
    Route::delete('/admin/menus/{id}', [App\Http\Controllers\MenuController::class, 'destroy']);

    // --- 5. GESTION DES AVIS (Employés & Admins) ---
    // Route pour récupérer tous les avis qui attendent d'être modérés
    Route::get('/admin/avis/pending', [App\Http\Controllers\AvisController::class, 'getPending']);
    // Route pour changer le statut d'un avis de "en attente" à "validé"
    Route::patch('/admin/avis/{id}/validate', [App\Http\Controllers\AvisController::class, 'valider']);
    // Route pour supprimer définitivement un avis refusé
    Route::delete('/admin/avis/{id}', [App\Http\Controllers\AvisController::class, 'destroy']);
    // Route permettant au client d'envoyer son avis sur une commande terminée
    Route::post('/avis', [App\Http\Controllers\AvisController::class, 'store']);
});