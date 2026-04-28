<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id', 'vehicule_id', 'date_debut',
        'date_fin', 'prix_total', 'statut', 'notes'
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin'   => 'date',
    ];

    // Appartient à un client
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    // Appartient à un véhicule
    public function vehicule()
    {
        return $this->belongsTo(Vehicule::class);
    }

    // A un paiement
    public function paiement()
    {
        return $this->hasOne(Paiement::class);
    }

    // Nombre de jours
    public function getNbJoursAttribute()
    {
        return $this->date_debut->diffInDays($this->date_fin);
    }
}