<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicule extends Model
{
    use HasFactory;

    protected $fillable = [
        'categorie_id', 'agence_id', 'marque', 'modele',
        'annee', 'immatriculation', 'prix_par_jour',
        'statut', 'image', 'description'
    ];

    // Appartient à une catégorie
    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    // Appartient à une agence
    public function agence()
    {
        return $this->belongsTo(Agence::class);
    }

    // A plusieurs réservations
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    // Scope pour les véhicules disponibles
    public function scopeDisponible($query)
    {
        return $query->where('statut', 'disponible');
    }
}