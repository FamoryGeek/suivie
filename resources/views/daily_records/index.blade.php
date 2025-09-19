@extends('layouts.app')

@section('title', 'Saisies Quotidiennes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-calendar-day me-2"></i>Saisies Quotidiennes</h1>
    <a href="{{ route('daily-records.create') }}" class="btn btn-success">
        <i class="bi bi-plus-lg me-1"></i>
        Nouvelle saisie
    </a>
</div>

@if($dailyRecords->count() > 0)
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-success">
                        <tr>
                            <th>Date</th>
                            <th>Nb Poules</th>
                            <th>Œufs Collectés</th>
                            <th>Aliment distribué</th>
                            <th>Taux de ponte</th>
                            <th>Mortalité</th>
                            <th>Observations</th>
                            <th width="120">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dailyRecords as $record)
                            <tr>
                                <td>
                                    <strong>{{ \Carbon\Carbon::parse($record->date)->format('d/m/Y') }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ $record->nombre_poules_calcule }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-warning text-dark">
                                        <i class="bi bi-egg me-1"></i>
                                        {{ $record->oeufs_collectes }}
                                    </span>
                                </td>
                                <td>
                                    <span class="text-primary fw-bold">
                                        {{ number_format($record->consommation, 2) }} kg
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-primary">
                                        {{ number_format($record->taux_ponte_calcule, 1) }} %
                                    </span>
                                </td>
                                <td>
                                    @if($record->mortalite > 0)
                                        <span class="badge bg-danger">{{ $record->mortalite }}</span>
                                    @else
                                        <span class="text-muted">0</span>
                                    @endif
                                </td>
                                <td>
                                    @if($record->observations)
                                        <span class="text-muted" title="{{ $record->observations }}">
                                            {{ Str::limit($record->observations, 30) }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('daily-records.edit', $record) }}"
                                           class="btn btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('daily-records.destroy', $record) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette saisie ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if($dailyRecords->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $dailyRecords->links() }}
        </div>
    @endif
@else
    <div class="text-center py-5">
        <i class="bi bi-calendar-x display-1 text-muted"></i>
        <h3 class="mt-3 text-muted">Aucune saisie enregistrée</h3>
        <p class="text-muted">Commencez par enregistrer votre première saisie quotidienne.</p>
        <a href="{{ route('daily-records.create') }}" class="btn btn-success">
            <i class="bi bi-plus-lg me-1"></i>
            Nouvelle saisie
        </a>
    </div>
@endif
@endsection
