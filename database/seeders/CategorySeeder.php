<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Electronique',
            'Meubles',
            'Vêtements',
            'Santé',
            'Automobile',
        ];

        foreach ($categories as $nom_categorie) {
            // \DB::table('categories')->insert([
            //     'nom_categorie' => $nom_categorie,
            //     'created_at' => now(),
            //     'updated_at' => now(),
            // ]);
            Category::create([
                'nom_categorie' => $nom_categorie,
            ]);
        }

    }
}
