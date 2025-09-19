@extends('layouts.app')

@section('title', 'Ajouter un Aliment')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="bi bi-plus-circle me-2"></i>
                    Ajouter un nouvel aliment
                </h4>
            </div>
            <div class="card-body">
                <form action="{{ route('feeds.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom de l'aliment *</label>
                        <input type="text" 
                               class="form-control @error('nom') is-invalid @enderror" 
                               id="nom" 
                               name="nom" 
                               value="{{ old('nom') }}" 
                               required>
                        @error('nom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="unite" class="form-label">Unité de mesure *</label>
                        <select class="form-select @error('unite') is-invalid @enderror" 
                                id="unite" 
                                name="unite" 
                                required>
                            <option value="">Sélectionner une unité</option>
                            <option value="kg" {{ old('unite') == 'kg' ? 'selected' : '' }}>Kilogrammes (kg)</option>
                            <option value="g" {{ old('unite') == 'g' ? 'selected' : '' }}>Grammes (g)</option>
                            <option value="L" {{ old('unite') == 'L' ? 'selected' : '' }}>Litres (L)</option>
                            <option value="sacs" {{ old('unite') == 'sacs' ? 'selected' : '' }}>Sacs</option>
                        </select>
                        @error('unite')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="stock" class="form-label">Stock initial *</label>
                        <input type="number" 
                               class="form-control @error('stock') is-invalid @enderror" 
                               id="stock" 
                               name="stock" 
                               value="{{ old('stock') }}" 
                               step="0.01" 
                               min="0" 
                               required>
                        @error('stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Quantité initiale en stock</div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-lg me-1"></i>
                            Enregistrer
                        </button>
                        <a href="{{ route('feeds.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i>
                            Retour
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
