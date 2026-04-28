@extends('layouts.app')
@section('title', 'Enregistrer paiement')

@section('content')
<h2 class="mb-4">Enregistrer le paiement pour la réservation #{{ $reservation->id }}</h2>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-body">
                <h5>Détails de la réservation</h5>
                <hr>
                <p><strong>Client :</strong> {{ $reservation->client->nom_complet }}</p>
                <p><strong>Véhicule :</strong> {{ $reservation->vehicule->marque }} {{ $reservation->vehicule->modele }}</p>
                <p><strong>Dates :</strong> {{ $reservation->date_debut->format('d/m/Y') }} - {{ $reservation->date_fin->format('d/m/Y') }}</p>
                <p><strong>Total :</strong> <span class="fs-4 fw-bold text-success">{{ number_format($reservation->prix_total, 2) }} DH</span></p>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('paiements.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="reservation_id" value="{{ $reservation->id }}">
                    
                    <div class="mb-3">
                        <label class="form-label">Montant à payer *</label>
                        <input type="number" name="montant" step="0.01" class="form-control" value="{{ $reservation->prix_total }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Méthode de paiement *</label>
                        <select name="methode" class="form-select" required>
                            <option value="especes">Espèces</option>
                            <option value="carte">Carte bancaire</option>
                            <option value="virement">Virement bancaire</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Référence (optionnel)</label>
                        <input type="text" name="reference" class="form-control" placeholder="Ex: CHQ123456">
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-circle me-1"></i>Confirmer le paiement
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection