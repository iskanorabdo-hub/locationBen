@extends('layouts.app')
@section('title', $vehicule->marque.' '.$vehicule->modele)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>{{ $vehicule->marque }} {{ $vehicule->modele }} ({{ $vehicule->annee }})</h2>
    <div>
        <a href="{{ route('vehicules.edit', $vehicule) }}" class="btn btn-warning">Modifier</a>
        <a href="{{ route('vehicules.index') }}" class="btn btn-secondary">Retour</a>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        @if($vehicule->image)
            <img src="{{ asset('storage/'.$vehicule->image) }}" class="img-fluid rounded" alt="{{ $vehicule->marque }}">
        @else
            <div class="bg-light text-center p-5 rounded">
                <i class="bi bi-car-front fs-1 text-muted"></i>
                <p class="mt-2 text-muted">Pas d'image</p>
            </div>
        @endif
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <table class="table">
                    <tr><th width="200">Catégorie :</th><td>{{ $vehicule->categorie->nom }}</td></tr>
                    <tr><th>Agence :</th><td>{{ $vehicule->agence->nom }} - {{ $vehicule->agence->ville }}</td></tr>
                    <tr><th>Immatriculation :</th><td><code>{{ $vehicule->immatriculation }}</code></td></tr>
                    <tr><th>Prix par jour :</th><td><strong>{{ number_format($vehicule->prix_par_jour, 2) }} DH</strong></td></tr>
                    <tr><th>Statut :</th>
                        <td>
                            @php $c = ['disponible'=>'success','loue'=>'danger','maintenance'=>'warning']; @endphp
                            <span class="badge bg-{{ $c[$vehicule->statut] }}">{{ $vehicule->statut }}</span>
                        </td>
                    </tr>
                    <tr><th>Description :</th><td>{{ $vehicule->description ?: 'Aucune description' }}</td></tr>
                </table>
            </div>
        </div>
        
        @if($vehicule->reservations->count() > 0)
        <div class="card mt-3">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Historique des réservations</h5>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr><th>Client</th><th>Dates</th><th>Statut</th></tr>
                    </thead>
                    <tbody>
                        @foreach($vehicule->reservations as $res)
                        <tr>
                            <td>{{ $res->client->nom_complet }}</td>
                            <td>{{ $res->date_debut->format('d/m/Y') }} - {{ $res->date_fin->format('d/m/Y') }}</td>
                            <td><span class="badge bg-{{ ['en_attente'=>'warning','confirmee'=>'success','annulee'=>'danger','terminee'=>'secondary'][$res->statut] }}">{{ $res->statut }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection