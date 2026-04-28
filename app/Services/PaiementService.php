<?php

namespace App\Services;

use App\Models\Paiement;
use App\Models\Reservation;
use Carbon\Carbon;

class PaiementService
{
    public function creerPaiement(Reservation $reservation, string $methode, ?float $montant = null)
    {
        $montant = $montant ?? $reservation->prix_total;
        
        return Paiement::create([
            'reservation_id' => $reservation->id,
            'montant' => $montant,
            'methode' => $methode,
            'statut' => 'paye',
            'date_paiement' => Carbon::now(),
            'reference' => 'PAY-' . strtoupper(uniqid()),
        ]);
    }
    
    public function verifierPaiement(Paiement $paiement): bool
    {
        // Logique de vérification du paiement
        return $paiement->statut === 'paye';
    }
    
    public function rembourser(Paiement $paiement): bool
    {
        $paiement->update(['statut' => 'rembourse']);
        $paiement->reservation->update(['statut' => 'annulee']);
        
        return true;
    }
}