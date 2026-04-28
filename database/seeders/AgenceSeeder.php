<?php

namespace Database\Seeders;

use App\Models\Agence;
use Illuminate\Database\Seeder;

class AgenceSeeder extends Seeder
{
    public function run(): void
    {
        $agences = [
            ['nom' => 'Agence Rabat Centre', 'adresse' => 'Avenue Mohammed V', 'ville' => 'Rabat',        'telephone' => '0537001122'],
            ['nom' => 'Agence Casablanca',   'adresse' => 'Bd Hassan II',       'ville' => 'Casablanca',  'telephone' => '0522334455'],
            ['nom' => 'Agence Marrakech',    'adresse' => 'Av de la Menara',    'ville' => 'Marrakech',   'telephone' => '0524667788'],
        ];

        foreach ($agences as $agence) {
            Agence::create($agence);
        }
    }
}