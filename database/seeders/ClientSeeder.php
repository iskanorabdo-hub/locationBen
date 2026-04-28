<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            [
                'nom'             => 'Alami',
                'prenom'          => 'Youssef',
                'email'           => 'youssef.alami@email.com',
                'telephone'       => '0661112233',
                'cin'             => 'BE123456',
                'permis_conduire' => 'P123456',
                'date_naissance'  => '1990-05-15',
                'adresse'         => 'Rabat, Agdal',
            ],
            [
                'nom'             => 'Benali',
                'prenom'          => 'Fatima',
                'email'           => 'fatima.benali@email.com',
                'telephone'       => '0677889900',
                'cin'             => 'CD789012',
                'permis_conduire' => 'P789012',
                'date_naissance'  => '1988-11-20',
                'adresse'         => 'Casablanca, Maarif',
            ],
        ];

        foreach ($clients as $client) {
            Client::create($client);
        }
    }
}