@extends('layouts.app')
@section('title', 'Paiement #'.$paiement->id)

@section('content')
<div class="card">
    <div class="card-header bg-success text-white">
        <h4 class="mb-0">Reçu de paiement #{{ $paiement->id }}</h4>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h5>Informations client</h5>
                <p>
                    {{ $paiement->reservation->client->nom_complet }}<br>
                    {{ $paiement->reservation->client->email }}<br>
                    {{ $paiement->reservation->client->telephone }}
                </p>
            </div>
            <div class="col-md-6">
                <h5>Détails paiement</h5>
                <table class="table table-sm">
                    <tr><th>Réservation :</th><td>#{{ $paiement->reservation_id }}</td></tr>
                    <tr><th>Montant :</th><td><strong>{{ number_format($paiement->montant, 2) }} DH</strong></td></tr>
                    <tr><th>Méthode :</th><td>{{ $paiement->methode }}</td></tr>
                    <tr><th>Statut :</th><td><span class="badge bg-success">{{ $paiement->statut }}</span></td></tr>
                    <tr><th>Date :</th><td>{{ $paiement->date_paiement->format('d/m/Y H:i') }}</td></tr>
                    <tr><th>Référence :</th><td><code>{{ $paiement->reference }}</code></td></tr>
                </table>
            </div>
        </div>
        
        <div class="mt-3">
            <a href="{{ route('reservations.show', $paiement->reservation_id) }}" class="btn btn-primary">
                Voir la réservation
            </a>
            <button onclick="window.print()" class="btn btn-secondary">
                <i class="bi bi-printer"></i> Imprimer
            </button>
        </div>
    </div>
</div>
@endsection