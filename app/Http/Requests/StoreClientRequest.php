<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom'             => 'required|string|max:100',
            'prenom'          => 'required|string|max:100',
            'email'           => 'required|email|unique:clients,email',
            'telephone'       => 'required|string|max:20',
            'cin'             => 'required|string|unique:clients,cin',
            'permis_conduire' => 'required|string|unique:clients,permis_conduire',
            'date_naissance'  => 'required|date|before:-18 years',
            'adresse'         => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique'           => 'Cet email est déjà utilisé.',
            'cin.unique'             => 'Ce CIN est déjà enregistré.',
            'date_naissance.before'  => 'Le client doit avoir au moins 18 ans.',
        ];
    }
}