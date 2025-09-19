@extends('layouts.app')

@section('title', 'Détails - ' . $moisNom . ' ' . $annee)

@section('content')
    <div class="container-fluid py-4">
        <!-- Header avec navigation -->
        <div class="row mb-4">
            <div class="col-md-8">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('reports.index') }}" class="text-decoration-none">
                                <i class="bi bi-graph-up me-1"></i>Rapports
                            </a>
                        </li>
                        <li class="breadcrumb-item active">{{ $moisNom }} {{ $annee }}</li>
                    </ol>
                </nav>
                <h1 class="h3 mb-0">Détails - {{ $moisNom }} {{ $annee }}</h1>
                <p class="text-muted">Analyse détaillée du mois sélectionné</p>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="btn-group">
                    <button type="button" class="btn btn-outline-success" onclick="exportMoisDetails('csv')">
                        <i class="bi bi-file-earmark-spreadsheet me-1"></i>
                        CSV
                    </button>
                    <button type="button" class="btn btn-outline-danger" onclick="exportMoisDetails('pdf')">
                        <i class="bi bi-file-earmark-pdf me-1"></i>
                        PDF
                    </button>
                </div>
            </div>
        </div>

        <!-- Résumé du mois -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-calendar-month me-2"></i>
                            Résumé {{ $moisNom }} {{ $annee }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-lg-2 col-md-4 col-6 mb-3">
                                <div class="border-end">
                                    <h4 class="text-primary mb-1">{{ number_format($resumeMois->total_oeufs) }}</h4>
                                    <small class="text-muted">Total œufs</small>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-4 col-6 mb-3">
                                <div class="border-end">
                                    <h4 class="text-success mb-1">{{ number_format($resumeMois->taux_ponte_moyen, 1) }}%
                                    </h4>
                                    <small class="text-muted">Taux ponte</small>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-4 col-6 mb-3">
                                <div class="border-end">
                                    <h4 class="text-warning mb-1">{{ number_format($resumeMois->consommation_totale, 1) }}
                                        kg</h4>
                                    <small class="text-muted">Consommation</small>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-4 col-6 mb-3">
                                <div class="border-end">
                                    <h4 class="text-info mb-1">{{ number_format($resumeMois->moyenne_oeufs_jour, 1) }}</h4>
                                    <small class="text-muted">Moy. œufs/jour</small>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-4 col-6 mb-3">
                                <div class="border-end">
                                    <h4 class="text-secondary mb-1">
                                        {{ number_format($resumeMois->consommation_poule_jour, 0) }}g</h4>
                                    <small class="text-muted">Conso/poule/jour</small>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-4 col-6 mb-3">
                                <h4 class="text-danger mb-1">{{ $resumeMois->mortalite_totale }}</h4>
                                <small class="text-muted">Mortalité</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Graphiques détaillés -->
        <div class="row mb-4">
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent">
                        <h5 class="card-title mb-0">Évolution quotidienne - Œufs</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="oeufsDetailChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent">
                        <h5 class="card-title mb-0">Évolution quotidienne - Taux de ponte</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="tauxPonteChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tableau détaillé par jour -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Données quotidiennes</h5>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="showWeekends" checked>
                            <label class="form-check-label" for="showWeekends">
                                Afficher week-ends
                            </label>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0" id="dailyDetailsTable">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0 ps-4">Date</th>
                                        <th class="border-0">Jour</th>
                                        <th class="border-0">Nb Poules</th>
                                        <th class="border-0">Œufs</th>
                                        <th class="border-0">Taux ponte (%)</th>
                                        <th class="border-0">Consommation (kg)</th>
                                        <th class="border-0">Conso/poule (g)</th>
                                        <th class="border-0">Mortalité</th>
                                        <th class="border-0 pe-4">Observations</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($donneesQuotidiennes as $donnee)
                                        @php
                                            $nbPoules = $donnee->poule->nombre_poules ?? 0;
                                            $tauxPonte =
                                                $nbPoules > 0
                                                    ? round(($donnee->oeufs_collectes / $nbPoules) * 100, 1)
                                                    : 0;
                                            $consoParPoule =
                                                $nbPoules > 0 ? round(($donnee->consommation * 1000) / $nbPoules) : 0;
                                        @endphp
                                        <tr
                                            class="{{ in_array($donnee->jour_semaine, ['Samedi', 'Dimanche']) ? 'weekend-row' : '' }}">
                                            <td class="ps-4"><strong>{{ $donnee->date_formatee }}</strong></td>
                                            <td>
                                                <span
                                                    class="badge {{ in_array($donnee->jour_semaine, ['Samedi', 'Dimanche']) ? 'bg-secondary' : 'bg-light text-dark' }}">
                                                    {{ $donnee->jour_semaine }}
                                                </span>
                                            </td>
                                            <td>{{ number_format($nbPoules) }}</td>
                                            <td>
                                                <span class="badge bg-primary bg-opacity-10 text-primary">
                                                    {{ number_format($donnee->oeufs_collectes) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <span class="me-2">{{ $tauxPonte }}%</span>
                                                    <div class="progress flex-grow-1" style="height: 4px; width: 50px;">
                                                        <div class="progress-bar {{ $tauxPonte >= 70 ? 'bg-success' : ($tauxPonte >= 50 ? 'bg-warning' : 'bg-danger') }}"
                                                            style="width: {{ min($tauxPonte, 100) }}%"></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ number_format($donnee->consommation, 1) }}</td>
                                            <td>{{ $consoParPoule }}</td>
                                            <td>
                                                @if ($donnee->mortalite > 0)
                                                    <span class="badge bg-danger">{{ $donnee->mortalite }}</span>
                                                @else
                                                    <span class="text-success">-</span>
                                                @endif
                                            </td>
                                            <td class="pe-4">
                                                @if ($donnee->observations)
                                                    <span class="text-truncate d-inline-block" style="max-width: 150px;"
                                                        title="{{ $donnee->observations }}">
                                                        {{ $donnee->observations }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Données depuis Laravel
                const oeufsDetailData = @json($graphiqueOeufs);
                const tauxPonteData = @json($graphiqueTauxPonte);

                // Configuration commune
                const commonOptions = {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0,0,0,0.1)'
                            }
                        }
                    }
                };

                // Graphique œufs détaillé
                const oeufsDetailCtx = document.getElementById('oeufsDetailChart').getContext('2d');
                new Chart(oeufsDetailCtx, {
                    type: 'line',
                    data: {
                        labels: oeufsDetailData.labels,
                        datasets: [{
                            label: 'Œufs collectés',
                            data: oeufsDetailData.values,
                            borderColor: '#0d6efd',
                            backgroundColor: 'rgba(13, 110, 253, 0.1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#0d6efd',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2
                        }]
                    },
                    options: commonOptions
                });

                // Graphique taux de ponte
                const tauxPonteCtx = document.getElementById('tauxPonteChart').getContext('2d');
                new Chart(tauxPonteCtx, {
                    type: 'line',
                    data: {
                        labels: tauxPonteData.labels,
                        datasets: [{
                            label: 'Taux de ponte (%)',
                            data: tauxPonteData.values,
                            borderColor: '#198754',
                            backgroundColor: 'rgba(25, 135, 84, 0.1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: function(context) {
                                const value = context.parsed.y;
                                return value >= 70 ? '#198754' : value >= 50 ? '#ffc107' :
                                '#dc3545';
                            },
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2
                        }]
                    },
                    options: {
                        ...commonOptions,
                        scales: {
                            ...commonOptions.scales,
                            y: {
                                ...commonOptions.scales.y,
                                max: 100,
                                ticks: {
                                    callback: function(value) {
                                        return value + '%';
                                    }
                                }
                            }
                        }
                    }
                });

                // Gestion affichage week-ends
                const showWeekendsToggle = document.getElementById('showWeekends');
                const weekendRows = document.querySelectorAll('.weekend-row');

                showWeekendsToggle.addEventListener('change', function() {
                    weekendRows.forEach(row => {
                        row.style.display = this.checked ? '' : 'none';
                    });
                });
            });

            function exportMoisDetails(format) {
                const mois = '{{ $mois }}';
                const annee = '{{ $annee }}';
                window.location.href = `{{ route('reports.export-details') }}?mois=${mois}&annee=${annee}&format=${format}`;
            }
        </script>
    @endpush
@endsection
