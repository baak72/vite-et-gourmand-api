<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // Vérification que les données sont valides
        $request->validate([
            'email' => 'required|email',
            'titre' => 'required|string|min:5',
            'description' => 'required|string|min:10',
        ]);

        // Enregistrement du message de contact dans les logs
        Log::info('Nouveau message de contact :', [
            'email' => $request->email,
            'sujet' => $request->titre,
            'message' => $request->description
        ]);

        return response()->json(['message' => 'Message reçu avec succès !'], 200);
    }
}