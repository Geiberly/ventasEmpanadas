<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ImportRecipesFromCsvSeeder extends Seeder
{
    public function run(): void
    {
        $ingredientsCsv = storage_path('app/imports/ingredients_import.csv');
        $recipesCsv     = storage_path('app/imports/product_recipes_import.csv');


        if (!file_exists($ingredientsCsv) || !file_exists($recipesCsv)) {
            $this->command->warn('No se encontraron los CSV para importar. Verifica rutas.');
            return;
        }

        DB::transaction(function () use ($ingredientsCsv, $recipesCsv) {
            // 1) Ingredientes
            if (($h = fopen($ingredientsCsv, 'r')) !== false) {
                $header = fgetcsv($h);
                while (($row = fgetcsv($h)) !== false) {
                    $data = array_combine($header, $row);
                    if (!$data) continue;

                    $name = trim($data['name'] ?? '');
                    if ($name === '') continue;

                    $ing = Ingredient::firstOrNew(['name' => $name]);
                    $ing->unit = $data['unit'] ?: 'g';
                    $ing->cost_usd = (float) ($data['cost_usd'] ?? 0);
                    $ing->quantity_base = (float) ($data['quantity_base'] ?? 1000);
                    $ing->save();
                }
                fclose($h);
            }

            // 2) Recetas (product_ingredients)
            if (($h = fopen($recipesCsv, 'r')) !== false) {
                $header = fgetcsv($h);
                while (($row = fgetcsv($h)) !== false) {
                    $data = array_combine($header, $row);
                    if (!$data) continue;

                    $pname = trim($data['product_name'] ?? '');
                    $iname = trim($data['ingredient_name'] ?? '');
                    $qty   = (float) ($data['quantity_used'] ?? 0);

                    if ($pname === '' || $iname === '' || $qty <= 0) continue;

                    // OJO: ajusta si el nombre de producto en DB difiere del Excel
                    $product = Product::where('name', $pname)->first();
                    if (!$product) {
                        // intenta cercano: por ejemplo capitalizar o eliminar acentos si aplica
                        continue;
                    }

                    $ingredient = Ingredient::where('name', $iname)->first();
                    if (!$ingredient) continue;

                    // Inserta/actualiza
                    $product->ingredients()->syncWithoutDetaching([
                        $ingredient->id => ['quantity_used' => $qty],
                    ]);
                }
                fclose($h);
            }
        });
    }
}
