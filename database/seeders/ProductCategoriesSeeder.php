<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductCategory;

class ProductCategoriesSeeder extends Seeder
{
    public function run(): void
    {
        $cats = [
            ['name' => 'Empanadas', 'slug' => 'empanadas'],
            ['name' => 'Bebidas', 'slug' => 'bebidas'],
        ];

        foreach ($cats as $c) {
            ProductCategory::firstOrCreate(['slug' => $c['slug']], $c);
        }
    }
}
