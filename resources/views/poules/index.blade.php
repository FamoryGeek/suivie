@extends('layouts.app')

@section('title', 'Gestion des poules')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="bi bi-egg-fried me-2"></i>Gestion des Poules</h1>
        <a href="{{ route('poules.create') }}" class="btn btn-success">
            <i class="bi bi-plus-lg me-1"></i>
            Ajouter un mouvement
        </a>
    </div>
    <div class="alert alert-info">
        <h5>🐓 Effectif actuel :
            <strong>
                {{ $totalEntrees - $totalSorties - $totalMortalite }}
            </strong> poules
        </h5>
        <small>(Entrées : {{ $totalEntrees }} | Sorties : {{ $totalSorties }} | Mortalités : {{ $totalMortalite }})</small>
    </div>
    @if ($mouvements->count() > 0)
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-success">
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Nombre</th>
                                <th>Motif</th>
                                <th width="150">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($mouvements as $mvt)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($mvt->date)->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge {{ $mvt->type === 'entree' ? 'bg-success' : 'bg-danger' }}">
                                            {{ ucfirst($mvt->type) }}
                                        </span>
                                    </td>
                                    <td>{{ $mvt->nombre_poules }}</td>
                                    <td>{{ $mvt->motif ?? '-' }}</td>
                                    <td>
                                        <form action="{{ route('poules.destroy', $mvt) }}" method="POST"
                                            onsubmit="return confirm('Supprimer ce mouvement ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @if ($mouvements->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $mouvements->links() }}
            </div>
        @endif
    @else
        <div class="text-center py-5">
            <i class="bi bi-bag-x display-1 text-muted"></i>
            <h3 class="mt-3 text-muted">Aucun mouvement enregistré</h3>
            <p class="text-muted">Commencez par ajouter votre premier mouvement.</p>
            <a href="{{ route('poules.create') }}" class="btn btn-success">
                <i class="bi bi-plus-lg me-1"></i>
                Ajouter un mouvement
            </a>
        </div>
    @endif


@endsection
