<?php

namespace App\Services;

use App\Models\Reservation;

class DisponibiliteService
{
    public function estDisponible(int $vehiculeId, string $dateDebut, string $dateFin): bool
    {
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
    
    public function getVehiculesDisponibles(string $dateDebut, string $dateFin)
    {
        $vehicules = \App\Models\Vehicule::where('statut', 'disponible')->get();
        
        return $vehicules->filter(function ($vehicule) use ($dateDebut, $dateFin) {
            return $this->estDisponible($vehicule->id, $dateDebut, $dateFin);
        });
    }
}