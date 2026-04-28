@extends('layouts.app')
@section('title', 'Modifier véhicule')

@section('content')
<h2 class="mb-4">Modifier véhicule</h2>

<div class="card">
    <div class="card-body">
        <form action="{{ route('vehicules.update', $vehicule) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Catégorie *</label>
                    <select name="categorie_id" class="form-select @error('categorie_id') is-invalid @enderror">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('categorie_id', $vehicule->categorie_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">Agence *</label>
                    <select name="agence_id" class="form-select @error('agence_id') is-invalid @enderror">
                        @foreach($agences as $agence)
                            <option value="{{ $agence->id }}" {{ old('agence_id', $vehicule->agence_id) == $agence->id ? 'selected' : '' }}>
                                {{ $agence->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">Marque *</label>
                    <input type="text" name="marque" class="form-control" value="{{ old('marque', $vehicule->marque) }}">
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">Modèle *</label>
                    <input type="text" name="modele" class="form-control" value="{{ old('modele', $vehicule->modele) }}">
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">Année *</label>
                    <input type="number" name="annee" class="form-control" value="{{ old('annee', $vehicule->annee) }}">
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">Immatriculation *</label>
                    <input type="text" name="immatriculation" class="form-control" value="{{ old('immatriculation', $vehicule->immatriculation) }}">
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">Prix par jour *</label>
                    <input type="number" step="0.01" name="prix_par_jour" class="form-control" value="{{ old('prix_par_jour', $vehicule->prix_par_jour) }}">
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">Statut</label>
                    <select name="statut" class="form-select">
                        <option value="disponible" {{ $vehicule->statut == 'disponible' ? 'selected' : '' }}>Disponible</option>
                        <option value="loue" {{ $vehicule->statut == 'loue' ? 'selected' : '' }}>Loué</option>
                        <option value="maintenance" {{ $vehicule->statut == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">Nouvelle image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    @if($vehicule->image)<small>Image actuelle : {{ basename($vehicule->image) }}</small>@endif
                </div>
                
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $vehicule->description) }}</textarea>
                </div>
                
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    <a href="{{ route('vehicules.index') }}" class="btn btn-secondary ms-2">Annuler</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection