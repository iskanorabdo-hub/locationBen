<?php

namespace Database\Seeders;

use App\Models\Vehicule;
use Illuminate\Database\Seeder;

class VehiculeSeeder extends Seeder
{
    public function run(): void
    {
        $vehicules = [
            ['categorie_id'=>1,'agence_id'=>1,'marque'=>'Renault','modele'=>'Clio',   'annee'=>2022,'immatriculation'=>'12345-A-6','prix_par_jour'=>250],
            ['categorie_id'=>2,'agence_id'=>1,'marque'=>'Dacia',  'modele'=>'Logan',  'annee'=>2021,'immatriculation'=>'67890-B-7','prix_par_jour'=>300],
            ['categorie_id'=>3,'agence_id'=>2,'marque'=>'Toyota', 'modele'=>'RAV4',   'annee'=>2023,'immatriculation'=>'11111-C-8','prix_par_jour'=>600],
            ['categorie_id'=>5,'agence_id'=>2,'marque'=>'BMW',    'modele'=>'Serie 5','annee'=>2023,'immatriculation'=>'22222-D-9','prix_par_jour'=>1200],
            ['categorie_id'=>1,'agence_id'=>3,'marque'=>'Peugeot','modele'=>'208',    'annee'=>2022,'immatriculation'=>'33333-E-1','prix_par_jour'=>280],
        ];

        foreach ($vehicules as $v) {
            Vehicule::create($v);
        }
    }
}