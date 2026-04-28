@extends('layouts.app')
@section('title', 'Détails client')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-person-badge me-2"></i>{{ $client->nom_complet }}</h2>
    <div>
        <a href="{{ route('clients.edit', $client) }}" class="btn btn-warning">
            <i class="bi bi-pencil me-1"></i>Modifier
        </a>
        <a href="{{ route('clients.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>Retour
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Informations personnelles</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr><th width="150">Nom complet :</th><td>{{ $client->nom_complet }}</td></tr>
                    <tr><th>Email :</th><td>{{ $client->email }}</td></tr>
                    <tr><th>Téléphone :</th><td>{{ $client->telephone }}</td></tr>
                    <tr><th>CIN :</th><td>{{ $client->cin }}</td></tr>
                    <tr><th>Permis :</th><td>{{ $client->permis_conduire }}</td></tr>
                    <tr><th>Date naissance :</th><td>{{ $client->date_naissance->format('d/m/Y') }} ({{ $client->date_naissance->age }} ans)</td></tr>
                    <tr><th>Adresse :</th><td>{{ $client->adresse ?: 'Non renseignée' }}</td></tr>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Historique des réservations</h5>
            </div>
            <div class="card-body p-0">
                @if($client->reservations->count() > 0)
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr><th>Véhicule</th><th>Dates</th><th>Statut</th></tr>
                    </thead>
                    <tbody>
                        @foreach($client->reservations as $res)
                        <tr>
                            <td>{{ $res->vehicule->marque }} {{ $res->vehicule->modele }}</td>
                            <td>{{ $res->date_debut->format('d/m/Y') }} - {{ $res->date_fin->format('d/m/Y') }}</td>
                            <td><span class="badge bg-{{ ['en_attente'=>'warning','confirmee'=>'success','annulee'=>'danger'][$res->statut] ?? 'secondary' }}">{{ $res->statut }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <p class="text-center text-muted py-3">Aucune réservation</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection