<?php

namespace Database\Seeders;

use App\Models\Categorie;
use Illuminate\Database\Seeder;

class CategorieSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nom' => 'Citadine',  'description' => 'Petite voiture de ville'],
            ['nom' => 'Berline',   'description' => 'Voiture de taille moyenne'],
            ['nom' => 'SUV',       'description' => 'Véhicule tout-terrain'],
            ['nom' => 'Utilitaire','description' => 'Véhicule de transport'],
            ['nom' => 'Luxe',      'description' => 'Véhicule haut de gamme'],
        ];

        foreach ($categories as $cat) {
            Categorie::create($cat);
        }
    }
}