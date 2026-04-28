@extends('layouts.app')
@section('title', 'Réservations')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-calendar-check me-2"></i>Réservations</h2>
    <a href="{{ route('reservations.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Nouvelle
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th><th>Client</th><th>Véhicule</th>
                    <th>Du</th><th>Au</th><th>Prix total</th><th>Statut</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservations as $r)
                <tr>
                    <td>{{ $r->id }}</td>
                    <td>{{ $r->client->nom_complet }}</td>
                    <td>{{ $r->vehicule->marque }} {{ $r->vehicule->modele }}</td>
                    <td>{{ $r->date_debut->format('d/m/Y') }}</td>
                    <td>{{ $r->date_fin->format('d/m/Y') }}</td>
                    <td>{{ number_format($r->prix_total, 2) }} DH</td>
                    <td>
                        @php $c = ['en_attente'=>'warning','confirmee'=>'success','annulee'=>'danger','terminee'=>'secondary']; @endphp
                        <span class="badge bg-{{ $c[$r->statut] ?? 'secondary' }}">{{ $r->statut }}</span>
                    </td>
                    <td>
                        <a href="{{ route('reservations.show', $r) }}" class="btn btn-sm btn-outline-info">
                            <i class="bi bi-eye"></i>
                        </a>
                        @if($r->statut === 'en_attente')
                        <form action="{{ route('reservations.confirmer', $r) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-outline-success" title="Confirmer">
                                <i class="bi bi-check-lg"></i>
                            </button>
                        </form>
                        @endif
                        @if($r->statut === 'confirmee')
                        <form action="{{ route('reservations.terminer', $r) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-outline-secondary" title="Terminer">
                                <i class="bi bi-flag"></i>
                            </button>
                        </form>
                        @endif
                        @if(in_array($r->statut, ['en_attente','confirmee']))
                        <form action="{{ route('reservations.destroy', $r) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Annuler cette réservation ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-x-lg"></i></button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted">Aucune réservation.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $reservations->links() }}</div>
</div>
@endsection