<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Repositories\MenuRepository;

class MenuController extends Controller
{
    protected $menuRepository;

    public function __construct(MenuRepository $menuRepository)
    {
        $this->menuRepository = $menuRepository;
    }

    public function show($id)
    {
        $menu = $this->menuRepository->getById($id);

        if (!$menu) {
            return response()->json(['message' => 'Menu introuvable'], 404);
        }

        return response()->json($menu);
    }

    public function index(Request $request)
    {
        $menus = $this->menuRepository->getAllWithFilters(
            $request->theme, 
            $request->regime, 
            $request->prixMax
        );

        return response()->json($menus);
    }

    // --- Fonctions Admin ---
    public function store(Request $request)
    {
        $menu = $this->menuRepository->create($request->all());

        return response()->json(['message' => 'Menu créé avec succès', 'menu' => $menu], 201);
    }

    public function update(Request $request, $id)
    {
        $menu = $this->menuRepository->update($id, $request->all());

        return response()->json(['message' => 'Menu modifié avec succès', 'menu' => $menu]);
    }

    public function destroy($id)
    {
        $this->menuRepository->delete($id);

        return response()->json(['message' => 'Menu supprimé avec succès']);
    }
}