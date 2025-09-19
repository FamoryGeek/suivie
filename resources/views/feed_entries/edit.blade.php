@extends('layouts.app')

@section('title', 'Modifier l\'Entrée')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="bi bi-pencil me-2"></i>
                    Modifier l'entrée d'aliment
                </h4>
            </div>
            <div class="card-body">
                <form action="{{ route('feed-entries.update', $feedEntry) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="feed_id" class="form-label">Aliment *</label>
                                <select class="form-select @error('feed_id') is-invalid @enderror" 
                                        id="feed_id" 
                                        name="feed_id" 
                                        required>
                                    <option value="">Sélectionner un aliment</option>
                                    @foreach($feeds as $feed)
                                        <option value="{{ $feed->id }}" 
                                                {{ old('feed_id', $feedEntry->feed_id) == $feed->id ? 'selected' : '' }}>
                                            {{ $feed->nom }} ({{ $feed->unite }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('feed_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="date" class="form-label">Date *</label>
                                <input type="date" 
                                       class="form-control @error('date') is-invalid @enderror" 
                                       id="date" 
                                       name="date" 
                                       value="{{ old('date', $feedEntry->date) }}" 
                                       required>
                                @error('date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="quantite" class="form-label">Quantité *</label>
                                <input type="number" 
                                       class="form-control @error('quantite') is-invalid @enderror" 
                                       id="quantite" 
                                       name="quantite" 
                                       value="{{ old('quantite', $feedEntry->quantite) }}" 
                                       step="0.01" 
                                       min="0.01" 
                                       required>
                                @error('quantite')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="fournisseur" class="form-label">Fournisseur</label>
                                <input type="text" 
                                       class="form-control @error('fournisseur') is-invalid @enderror" 
                                       id="fournisseur" 
                                       name="fournisseur" 
                                       value="{{ old('fournisseur', $feedEntry->fournisseur) }}">
                                @error('fournisseur')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" 
                                  id="notes" 
                                  name="notes" 
                                  rows="3">{{ old('notes', $feedEntry->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-lg me-1"></i>
                            Mettre à jour
                        </button>
                        <a href="{{ route('feed-entries.index') }}" class="btn btn-secondary">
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
