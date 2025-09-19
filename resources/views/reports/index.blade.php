@extends('layouts.app')

@section('title', 'Rapports Mensuels')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-0">Rapports Mensuels</h1>
            <p class="text-muted">Analyse détaillée de la performance de votre élevage</p>
        </div>
        <div class="col-md-4 text-md-end">
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-outline-success" onclick="exportData('excel')">
                    <i class="bi bi-file-earmark-spreadsheet me-1"></i>
                    Exporter Excel
                </button>
                <button type="button" class="btn btn-outline-danger" onclick="exportData('pdf')">
                    <i class="bi bi-file-earmark-pdf me-1"></i>
                    Exporter PDF
                </button>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    @include('reports._filters')

    <!-- Tableau des rapports -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="reportsTable">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0 ps-4">Mois</th>
                                    <th class="border-0">Poules (début)</th>
                                    <th class="border-0">Total Œufs</th>
                                    <th class="border-0">Consommation (kg)</th>
                                    <th class="border-0">Moy. Œufs/jour</th>
                                    <th class="border-0">Conso/poule/jour (g)</th>
                                    <th class="border-0">Taux de ponte (%)</th>
                                    <th class="border-0">Mortalité</th>
                                    <th class="border-0 pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rapportsMensuels as $rapport)
                                <tr>
                                    <td class="ps-4">
                                        <strong>{{ ucfirst($rapport->mois_nom) }} {{ $rapport->annee }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-info text-dark">
                                            {{ $rapport->nombre_poules }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary bg-opacity-10 text-primary">
                                            {{ number_format($rapport->total_oeufs) }}
                                        </span>
                                    </td>
                                    <td>{{ number_format($rapport->consommation_totale, 1) }}</td>
                                    <td>{{ number_format($rapport->moyenne_oeufs_jour, 1) }}</td>
                                    <td>{{ number_format($rapport->consommation_poule_jour, 0) }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="me-2">{{ number_format($rapport->taux_ponte_moyen, 1) }}%</span>
                                            <div class="progress flex-grow-1" style="height: 6px;">
                                                <div class="progress-bar {{ $rapport->taux_ponte_moyen >= 70 ? 'bg-success' : 'bg-warning' }}"
                                                     style="width: {{ $rapport->taux_ponte_moyen }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($rapport->mortalite_totale > 0)
                                            <span class="text-danger">{{ $rapport->mortalite_totale }}</span>
                                        @else
                                            <span class="text-success">0</span>
                                        @endif
                                    </td>
                                    <td class="pe-4">
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-primary"
                                                    onclick="voirDetails('{{ $rapport->mois }}', '{{ $rapport->annee }}')">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-success"
                                                    onclick="exportMois('{{ $rapport->mois }}', '{{ $rapport->annee }}')">
                                                <i class="bi bi-download"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                                            Aucun rapport disponible pour cette période
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Résumé statistiques -->
    @if($rapportsMensuels->count() > 0)
        @include('reports._resume')
    @endif
</div>

@push('scripts')
<script>
function exportData(format) {
    const params = new URLSearchParams(window.location.search);
    if (format === 'pdf') {
        window.location.href = '{{ route("reports.export.pdf") }}?' + params.toString();
    } else if (format === 'excel') {
        window.location.href = '{{ route("reports.export.excel") }}?' + params.toString();
    }
}

function voirDetails(mois, annee) {
    window.location.href = `{{ route('reports.details', ['mois' => ':mois', 'annee' => ':annee']) }}`
        .replace(':mois', mois)
        .replace(':annee', annee);
}

function exportMois(mois, annee) {
    window.location.href = `{{ route('reports.export-month') }}?mois=${mois}&annee=${annee}`;
}
</script>
@endpush
@endsection
