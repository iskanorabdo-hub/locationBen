<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agence extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'adresse', 'ville', 'telephone', 'email'];

    public function vehicules()
    {
        return $this->hasMany(Vehicule::class);
    }
}