@extends('layouts.app')
@section('title', 'Nouvelle réservation')

@section('content')
<h2 class="mb-4">Nouvelle réservation</h2>

<div class="card">
    <div class="card-body">
        <form action="{{ route('reservations.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Client *</label>
                    <select name="client_id" class="form-select @error('client_id') is-invalid @enderror">
                        <option value="">-- Sélectionner un client --</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                {{ $client->nom_complet }} ({{ $client->cin }})
                            </option>
                        @endforeach
                    </select>
                    @error('client_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Véhicule *</label>
                    <select name="vehicule_id" class="form-select @error('vehicule_id') is-invalid @enderror">
                        <option value="">-- Sélectionner un véhicule --</option>
                        @foreach($vehicules as $v)
                            <option value="{{ $v->id }}" {{ old('vehicule_id') == $v->id ? 'selected' : '' }}>
                                {{ $v->marque }} {{ $v->modele }} — {{ number_format($v->prix_par_jour, 2) }} DH/j
                            </option>
                        @endforeach
                    </select>
                    @error('vehicule_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Date de début *</label>
                    <input type="date" name="date_debut" class="form-control @error('date_debut') is-invalid @enderror"
                           value="{{ old('date_debut') }}" min="{{ date('Y-m-d') }}">
                    @error('date_debut')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Date de fin *</label>
                    <input type="date" name="date_fin" class="form-control @error('date_fin') is-invalid @enderror"
                           value="{{ old('date_fin') }}">
                    @error('date_fin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-calendar-plus me-1"></i>Créer la réservation
                    </button>
                    <a href="{{ route('reservations.index') }}" class="btn btn-secondary ms-2">Annuler</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection