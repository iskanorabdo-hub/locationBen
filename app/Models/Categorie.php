<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'description'];

    // Une catégorie a plusieurs véhicules
    public function vehicules()
    {
        return $this->hasMany(Vehicule::class);
    }
}