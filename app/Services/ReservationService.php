<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\Vehicule;
use Carbon\Carbon;

class ReservationService
{
    /**
     * Vérifier si un véhicule est disponible entre deux dates
     */
    public function estDisponible(int $vehiculeId, string $dateDebut, string $dateFin): bool
    {
        // Chercher des réservations qui se chevauchent
        $conflit = Reservation::where('vehicule_id', $vehiculeId)
            ->whereIn('statut', ['en_attente', 'confirmee'])
            ->where(function ($query) use ($dateDebut, $dateFin) {
                $query->whereBetween('date_debut', [$dateDebut, $dateFin])
                      ->orWhereBetween('date_fin', [$dateDebut, $dateFin])
                      ->orWhere(function ($q) use ($dateDebut, $dateFin) {
                          $q->where('date_debut', '<=', $dateDebut)
                            ->where('date_fin', '>=', $dateFin);
                      });
            })->exists();

        return !$conflit;
    }

    /**
     * Calculer le prix total d'une réservation
     */
    public function calculerPrix(int $vehiculeId, string $dateDebut, string $dateFin): float
    {
        $vehicule  = Vehicule::findOrFail($vehiculeId);
        $debut     = Carbon::parse($dateDebut);
        $fin       = Carbon::parse($dateFin);
        $nbJours   = $debut->diffInDays($fin);

        return $vehicule->prix_par_jour * max($nbJours, 1);
    }

    /**
     * Créer une réservation
     */
    public function creer(array $data): Reservation
    {
        $prixTotal = $this->calculerPrix($data['vehicule_id'], $data['date_debut'], $data['date_fin']);

        $reservation = Reservation::create([
            'client_id'   => $data['client_id'],
            'vehicule_id' => $data['vehicule_id'],
            'date_debut'  => $data['date_debut'],
            'date_fin'    => $data['date_fin'],
            'prix_total'  => $prixTotal,
            'statut'      => 'en_attente',
            'notes'       => $data['notes'] ?? null,
        ]);

        // Mettre le véhicule en statut "loué"
        Vehicule::find($data['vehicule_id'])->update(['statut' => 'loue']);

        return $reservation;
    }

    /**
     * Annuler une réservation
     */
    public function annuler(Reservation $reservation): void
    {
        $reservation->update(['statut' => 'annulee']);
        $reservation->vehicule->update(['statut' => 'disponible']);
    }
}