<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Models\IngredientPrice;
use Illuminate\Http\Request;

class IngredientController extends Controller
{
    public function index()
    {
        $ingredients = Ingredient::with('prices')->orderBy('name')->get();
        return view('admin.ingredients.index', compact('ingredients'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:ingredients,name'],
            'unit' => ['required', 'in:g,ml,unidad'],
            'cost_usd' => ['required', 'numeric', 'min:0'],
            'quantity_base' => ['required', 'numeric', 'min:1'],
        ]);

        $ingredient = Ingredient::create($data);
        IngredientPrice::create([
            'ingredient_id' => $ingredient->id,
            'cost_usd' => $ingredient->cost_usd,
            'effective_from' => now()->toDateString(),
        ]);

        return back()->with('ok', 'Ingrediente agregado');
    }

    public function update(Request $request, Ingredient $ingredient)
    {
        $data = $request->validate([
            'cost_usd' => ['required', 'numeric', 'min:0'],
        ]);

        // Guarda historial antes de actualizar
        IngredientPrice::create([
            'ingredient_id' => $ingredient->id,
            'cost_usd' => $data['cost_usd'],
            'effective_from' => now()->toDateString(),
        ]);

        $ingredient->update($data);
        return back()->with('ok', "Precio de {$ingredient->name} actualizado");
    }

    public function destroy(Ingredient $ingredient)
    {
        $ingredient->delete();
        return back()->with('ok', 'Ingrediente eliminado');
    }
}
