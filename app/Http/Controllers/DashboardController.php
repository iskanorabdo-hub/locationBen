<?php

namespace App\Http\Controllers;

use App\Models\Vehicule;
use App\Models\Client;
use App\Models\Reservation;
use App\Models\Paiement;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_vehicules'    => Vehicule::count(),
            'vehicules_dispo'    => Vehicule::where('statut', 'disponible')->count(),
            'total_clients'      => Client::count(),
            'reservations_actives' => Reservation::whereIn('statut', ['en_attente','confirmee'])->count(),
            'revenus_mois'       => Paiement::where('statut', 'paye')
                                            ->whereMonth('created_at', now()->month)
                                            ->sum('montant'),
            'dernieres_reservations' => Reservation::with(['client','vehicule'])
                                                    ->latest()->take(5)->get(),
        ];

        return view('dashboard', compact('stats'));
    }
}