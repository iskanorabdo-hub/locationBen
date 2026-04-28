@extends('layouts.app')
@section('title', 'Paiements')

@section('content')
<h2 class="mb-4"><i class="bi bi-credit-card me-2"></i>Paiements</h2>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th><th>Client</th><th>Réservation</th>
                    <th>Montant</th><th>Méthode</th><th>Statut</th><th>Date</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($paiements as $paiement)
                <tr>
                    <td>{{ $paiement->id }}</td>
                    <td>{{ $paiement->reservation->client->nom_complet }}</td>
                    <td>#{{ $paiement->reservation_id }}</td>
                    <td>{{ number_format($paiement->montant, 2) }} DH</td>
                    <td>{{ $paiement->methode }}</td>
                    <td>
                        <span class="badge bg-{{ $paiement->statut == 'paye' ? 'success' : ($paiement->statut == 'rembourse' ? 'danger' : 'warning') }}">
                            {{ $paiement->statut }}
                        </span>
                    </td>
                    <td>{{ $paiement->date_paiement ? $paiement->date_paiement->format('d/m/Y') : '-' }}</td>
                    <td>
                        <a href="{{ route('paiements.show', $paiement) }}" class="btn btn-sm btn-outline-info">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted">Aucun paiement enregistré.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $paiements->links() }}</div>
</div>
@endsection