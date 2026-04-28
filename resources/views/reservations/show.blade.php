@extends('layouts.app')
@section('title', 'Détails réservation #'.$reservation->id)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Réservation #{{ $reservation->id }}</h2>
    <a href="{{ route('reservations.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-1"></i>Retour
    </a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Informations réservation</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr><th width="150">Client :</th><td>{{ $reservation->client->nom_complet }}</td></tr>
                    <tr><th>Véhicule :</th><td>{{ $reservation->vehicule->marque }} {{ $reservation->vehicule->modele }}</td></tr>
                    <tr><th>Date début :</th><td>{{ $reservation->date_debut->format('d/m/Y') }}</td></tr>
                    <tr><th>Date fin :</th><td>{{ $reservation->date_fin->format('d/m/Y') }}</td></tr>
                    <tr><th>Nombre de jours :</th><td>{{ $reservation->nb_jours }} jours</td></tr>
                    <tr><th>Prix total :</th><td><strong>{{ number_format($reservation->prix_total, 2) }} DH</strong></td></tr>
                    <tr><th>Statut :</th>
                        <td>
                            @php $c = ['en_attente'=>'warning','confirmee'=>'success','annulee'=>'danger','terminee'=>'secondary']; @endphp
                            <span class="badge bg-{{ $c[$reservation->statut] }}">{{ $reservation->statut }}</span>
                        </td>
                    </tr>
                    @if($reservation->notes)<tr><th>Notes :</th><td>{{ $reservation->notes }}</td></tr>@endif
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Paiement</h5>
            </div>
            <div class="card-body">
                @if($reservation->paiement)
                    <table class="table table-borderless">
                        <tr><th width="150">Montant :</th><td>{{ number_format($reservation->paiement->montant, 2) }} DH</td></tr>
                        <tr><th>Méthode :</th><td>{{ $reservation->paiement->methode }}</td></tr>
                        <tr><th>Statut :</th>
                            <td><span class="badge bg-{{ $reservation->paiement->statut == 'paye' ? 'success' : 'warning' }}">{{ $reservation->paiement->statut }}</span>
                            </td>
                        </tr>
                        <tr><th>Date :</th><td>{{ $reservation->paiement->date_paiement ? $reservation->paiement->date_paiement->format('d/m/Y H:i') : 'Non payé' }}</td></tr>
                        <tr><th>Référence :</th><td><code>{{ $reservation->paiement->reference }}</code></td></tr>
                    </table>
                @else
                    <p class="text-center text-muted">Aucun paiement enregistré</p>
                    <a href="{{ route('paiements.create', $reservation) }}" class="btn btn-primary w-100">
                        <i class="bi bi-credit-card me-1"></i>Enregistrer le paiement
                    </a>
                @endif
            </div>
        </div>
        
        @if($reservation->statut == 'en_attente' && !$reservation->paiement)
        <div class="card mt-3">
            <div class="card-body">
                <div class="d-flex gap-2">
                    <form action="{{ route('reservations.confirmer', $reservation) }}" method="POST">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-lg me-1"></i>Confirmer sans paiement
                        </button>
                    </form>
                    <form action="{{ route('reservations.destroy', $reservation) }}" method="POST" onsubmit="return confirm('Annuler cette réservation ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-x-lg me-1"></i>Annuler
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection