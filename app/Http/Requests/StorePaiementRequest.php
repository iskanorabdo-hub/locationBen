<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePaiementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reservation_id' => 'required|exists:reservations,id',
            'montant'        => 'required|numeric|min:0',
            'methode'        => 'required|in:especes,carte,virement',
            'reference'      => 'nullable|string|max:100',
        ];
    }
}