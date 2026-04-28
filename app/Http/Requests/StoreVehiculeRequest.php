<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreVehiculeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Récupérer l'ID du véhicule pour la modification
        $vehiculeId = $this->route('vehicule') ? $this->route('vehicule')->id : null;
        
        return [
            'categorie_id'    => 'required|exists:categories,id',
            'agence_id'       => 'required|exists:agences,id',
            'marque'          => 'required|string|max:100',
            'modele'          => 'required|string|max:100',
            'annee'           => 'required|integer|min:2000|max:' . date('Y'),
            'immatriculation' => [
                'required',
                'string',
                'max:20',
                // IGNORE l'ID actuel lors de la modification
                Rule::unique('vehicules', 'immatriculation')->ignore($vehiculeId)
            ],
            'prix_par_jour'   => 'required|numeric|min:0',
            'statut'          => 'in:disponible,loue,maintenance',
            'image'           => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'description'     => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'categorie_id.required'    => 'La catégorie est obligatoire.',
            'marque.required'          => 'La marque est obligatoire.',
            'modele.required'          => 'Le modèle est obligatoire.',
            'annee.required'           => 'L\'année est obligatoire.',
            'immatriculation.required' => 'L\'immatriculation est obligatoire.',
            'immatriculation.unique'   => '⚠️ Cette immatriculation existe déjà dans la base de données.',
            'immatriculation.max'      => 'L\'immatriculation ne doit pas dépasser 20 caractères.',
            'prix_par_jour.required'   => 'Le prix par jour est obligatoire.',
            'prix_par_jour.min'        => 'Le prix doit être supérieur à 0.',
        ];
    }
}