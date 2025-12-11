<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Ingredient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class RecipeController extends Controller
{
    /**
     * Muestra la grilla de productos/recetas.
     */
    public function index(Request $request)
    {
        $q = trim((string)$request->get('q', ''));


        $products = Product::query()
            ->with(['ingredients' => function ($q2) {
                $q2->select('ingredients.id', 'name', 'unit', 'cost_usd', 'quantity_base');
            }])
            ->when($q, function ($qq) use ($q) {
                // cross-DB case-insensitive
                $qq->whereRaw('LOWER(name) LIKE ?', ['%' . mb_strtolower($q, 'UTF-8') . '%']);
            })
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();


        return view('admin.recipes.index', compact('products'));
    }


    public function edit(Product $product)
    {
        $product->load('ingredients:id,name,unit,cost_usd,quantity_base');


        $ingredients = Ingredient::orderBy('name')
            ->get(['id', 'name', 'unit', 'cost_usd', 'quantity_base']);


        return view('admin.recipes.edit', compact('product', 'ingredients'));
    }


    /**
     * Agrega un ingrediente a un producto (receta).
     */
    public function store(Request $request, Product $product)
    {
        $data = $request->validate([
            'ingredient_id' => ['required', 'exists:ingredients,id'],
            'qty' => ['required', 'numeric', 'min:0.001'],
        ]);

        $product->ingredients()->syncWithoutDetaching([
            $data['ingredient_id'] => ['qty' => $data['qty']],
        ]);

        return back()->with('ok', "Ingrediente agregado a {$product->name}");
    }

    public function update(Request $request, Product $product, $ingredientId)
    {
        $data = $request->validate([
            'qty' => ['required', 'numeric', 'min:0.001'],
        ]);

        $product->ingredients()->updateExistingPivot($ingredientId, [
            'qty' => $data['qty']
        ]);

        return back()->with('ok', "Cantidad actualizada");
    }

    /**
     * Elimina un ingrediente de una receta.
     */
    public function destroy(Product $product, $ingredientId)
    {
        $product->ingredients()->detach($ingredientId);
        return back()->with('ok', 'Ingrediente eliminado de la receta');
    }
}
