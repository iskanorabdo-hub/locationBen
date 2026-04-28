@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<h2 class="mb-4">Dashboard</h2>

<!-- Statistiques -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card text-white" style="background:#4e73df">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="text-white-50 small">Véhicules total</div>
                        <div class="fs-3 fw-bold">{{ $stats['total_vehicules'] }}</div>
                    </div>
                    <i class="bi bi-car-front fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card text-white" style="background:#1cc88a">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="text-white-50 small">Disponibles</div>
                        <div class="fs-3 fw-bold">{{ $stats['vehicules_dispo'] }}</div>
                    </div>
                    <i class="bi bi-check-circle fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card text-white" style="background:#36b9cc">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="text-white-50 small">Clients</div>
                        <div class="fs-3 fw-bold">{{ $stats['total_clients'] }}</div>
                    </div>
                    <i class="bi bi-people fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card text-white" style="background:#f6c23e">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="text-white-50 small">Revenus ce mois</div>
                        <div class="fs-3 fw-bold">{{ number_format($stats['revenus_mois'], 2) }} DH</div>
                    </div>
                    <i class="bi bi-cash-stack fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Dernières réservations -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock-history me-2"></i>Dernières réservations</span>
        <a href="{{ route('reservations.create') }}" class="btn btn-sm btn-primary">+ Nouvelle</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Client</th><th>Véhicule</th><th>Du</th><th>Au</th><th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stats['dernieres_reservations'] as $r)
                <tr>
                    <td>{{ $r->client->nom_complet }}</td>
                    <td>{{ $r->vehicule->marque }} {{ $r->vehicule->modele }}</td>
                    <td>{{ $r->date_debut->format('d/m/Y') }}</td>
                    <td>{{ $r->date_fin->format('d/m/Y') }}</td>
                    <td>
                        @php
                            $badges = ['en_attente'=>'warning','confirmee'=>'success','annulee'=>'danger','terminee'=>'secondary'];
                        @endphp
                        <span class="badge bg-{{ $badges[$r->statut] ?? 'secondary' }}">{{ $r->statut }}</span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted">Aucune réservation</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection