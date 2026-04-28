@extends('layouts.app')
@section('title', 'Ajouter un véhicule')

@section('content')
<h2 class="mb-4">Ajouter un véhicule</h2>

<div class="card">
    <div class="card-body">
        <form action="{{ route('vehicules.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Catégorie *</label>
                    <select name="categorie_id" class="form-select @error('categorie_id') is-invalid @enderror">
                        <option value="">-- Sélectionner --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('categorie_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('categorie_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Agence *</label>
                    <select name="agence_id" class="form-select @error('agence_id') is-invalid @enderror">
                        <option value="">-- Sélectionner --</option>
                        @foreach($agences as $agence)
                            <option value="{{ $agence->id }}" {{ old('agence_id') == $agence->id ? 'selected' : '' }}>
                                {{ $agence->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('agence_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Marque *</label>
                    <input type="text" name="marque" class="form-control @error('marque') is-invalid @enderror"
                           value="{{ old('marque') }}" placeholder="Ex: Renault">
                    @error('marque')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Modèle *</label>
                    <input type="text" name="modele" class="form-control @error('modele') is-invalid @enderror"
                           value="{{ old('modele') }}" placeholder="Ex: Clio">
                    @error('modele')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Année *</label>
                    <input type="number" name="annee" class="form-control @error('annee') is-invalid @enderror"
                           value="{{ old('annee', date('Y')) }}" min="2000" max="{{ date('Y') }}">
                    @error('annee')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Immatriculation *</label>
                    <input type="text" name="immatriculation" class="form-control @error('immatriculation') is-invalid @enderror"
                           value="{{ old('immatriculation') }}" placeholder="Ex: 12345-A-6">
                    @error('immatriculation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Prix par jour (DH) *</label>
                    <input type="number" name="prix_par_jour" step="0.01"
                           class="form-control @error('prix_par_jour') is-invalid @enderror"
                           value="{{ old('prix_par_jour') }}">
                    @error('prix_par_jour')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>

                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>Enregistrer
                    </button>
                    <a href="{{ route('vehicules.index') }}" class="btn btn-secondary ms-2">Annuler</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
