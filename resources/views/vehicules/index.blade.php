@extends('layouts.app')
@section('title', 'Véhicules')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-car-front me-2"></i>Véhicules</h2>
    <a href="{{ route('vehicules.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Ajouter
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Marque / Modèle</th><th>Catégorie</th><th>Agence</th>
                    <th>Immat.</th><th>Prix/jour</th><th>Statut</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vehicules as $vehicule)
                <tr>
                    <td><strong>{{ $vehicule->marque }}</strong> {{ $vehicule->modele }} ({{ $vehicule->annee }})</td>
                    <td>{{ $vehicule->categorie->nom }}</td>
                    <td>{{ $vehicule->agence->nom }}</td>
                    <td><code>{{ $vehicule->immatriculation }}</code></td>
                    <td>{{ number_format($vehicule->prix_par_jour, 2) }} DH</td>
                    <td>
                        @php $c = ['disponible'=>'success','loue'=>'danger','maintenance'=>'warning']; @endphp
                        <span class="badge bg-{{ $c[$vehicule->statut] }}">{{ $vehicule->statut }}</span>
                    </td>
                    <td>
                        <a href="{{ route('vehicules.show', $vehicule) }}" class="btn btn-sm btn-outline-info">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('vehicules.edit', $vehicule) }}" class="btn btn-sm btn-outline-warning">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('vehicules.destroy', $vehicule) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Supprimer ce véhicule ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted">Aucun véhicule enregistré.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $vehicules->links() }}</div>
</div>
@endsection