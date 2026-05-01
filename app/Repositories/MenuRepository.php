<?php

namespace App\Repositories;

use App\Models\Menu;
use Illuminate\Support\Facades\DB;

class MenuRepository
{
    // 1. Récupérer un menu par son ID
    public function getById($id)
    {
        return Menu::where('id', $id)->first();
    }

    // 2. Récupérer tous les menus avec les filtres
    public function getAllWithFilters($theme, $regime, $prixMax)
    {
        $sql = "SELECT m.*, t.libelle as theme_libelle, r.libelle as regime_libelle 
                FROM menus m
                LEFT JOIN themes t ON m.theme_id = t.theme_id
                LEFT JOIN regimes r ON m.regime_id = r.regime_id
                WHERE 1=1";
        
        $params = [];

        if ($theme && $theme !== 'all') {
            $themeIds = ['Noel' => 1, 'Paques' => 2, 'Classique' => 3];
            $sql .= " AND m.theme_id = ?";
            $params[] = $themeIds[$theme] ?? null;
        }

        if ($regime && $regime !== 'all') {
            $regimeIds = ['Végétarien' => 1, 'Sans Gluten' => 2];
            $sql .= " AND m.regime_id = ?";
            $params[] = $regimeIds[$regime] ?? null;
        }

        if ($prixMax) {
            $sql .= " AND m.prix_par_personne <= ?";
            $params[] = $prixMax;
        }

        return DB::select($sql, $params);
    }

    // 3. Créer un menu
    public function create(array $data)
    {
        return Menu::create($data);
    }

    // 4. Mettre à jour un menu
    public function update($id, array $data)
    {
        $menu = Menu::findOrFail($id);
        $menu->update($data);
        return $menu;
    }

    // 5. Supprimer un menu
    public function delete($id)
    {
        $menu = Menu::findOrFail($id);
        $menu->delete();
        return true;
    }
}