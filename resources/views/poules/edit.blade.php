@extends('layouts.app')

@section('title', 'Modifier un mouvement poules')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="bi bi-plus-circle me-2"></i>
                        Modifier un mouvement de poules
                    </h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('poules.update', $poule) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="date" class="form-label">Date du mouvement</label>
                            <input type="date" class="form-control @error('date') is-invalid @enderror" id="date"
                                name="date" value="{{ old('date', $poule->date) }}" required>
                            @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="nombre_poules" class="form-label">Nombre de poules</label>
                            <input type="number" class="form-control @error('nombre_poules') is-invalid @enderror" id="nombre"
                                name="nombre_poules" value="{{ old('nombre_poules', $poule->nombre_poules) }}" required min="1">
                            @error('nombre_poules')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="type" class="form-label">Type de mouvement</label>
                            <select class="form-select @error('type') is-invalid @enderror" id="type" name="type"
                                required>
                                <option value="entree" {{ old('type', $poule->type) === 'entree' ? 'selected' : '' }}>Entrée
                                </option>
                                <option value="sortie" {{ old('type', $poule->type) === 'sortie' ? 'selected' : '' }}>Sortie
                                </option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="motif" class="form-label">Motif</label>
                            <input type="text" class="form-control @error('motif') is-invalid @enderror" id="motif"
                                name="motif" value="{{ old('motif', $poule->motif) }}"
                                placeholder="Ex : Achat, vente, réforme...">
                            @error('motif')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-lg me-1"></i>
                                Mettre à jour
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
