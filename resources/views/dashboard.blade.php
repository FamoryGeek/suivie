@extends('layouts.app')

@section('title', 'Dashboard - Élevage de Poules')

@section('content')
<div class="container-fluid py-4">
    <!-- Header with Month Filter -->
    <div class="row mb-4">
        <div class="col-12">
            <!-- Made header fully responsive with better month selector -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
                <div class="mb-3 mb-md-0">
                    <h1 class="h3 mb-1">Dashboard - {{ $availableMonths[array_search($selectedMonth, array_column($availableMonths, 'value'))]['label_fr'] ?? date('F Y') }}</h1>
                    <p class="text-muted mb-0">Vue d'ensemble de votre élevage de poules pondeuses</p>
                </div>

                <!-- Enhanced month selector with better styling and responsiveness -->
                <div class="month-selector">
                    <form method="GET" action="{{ route('dashboard') }}" class="d-flex align-items-center">
                        <label for="monthFilter" class="form-label me-2 mb-0 text-nowrap fw-semibold">
                            <i class="bi bi-calendar3 me-1"></i>Mois:
                        </label>
                        <select name="month" id="monthFilter" class="form-select form-select-sm" onchange="this.form.submit()" style="min-width: 150px;">
                            @foreach($availableMonths as $month)
                                <option value="{{ $month['value'] }}" {{ $selectedMonth == $month['value'] ? 'selected' : '' }}>
                                    {{ $month['label_fr'] }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Alerte taux de ponte -->
    @if($tauxPonteMoyen < 70)
    <div class="row mb-4">
        <div class="col-12">
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <strong>Attention!</strong> Le taux de ponte moyen est de {{ number_format($tauxPonteMoyen, 1) }}%,
                ce qui est en dessous du seuil recommandé de 70%.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    </div>
    @endif

    <!-- Improved responsive cards with better spacing -->
    <!-- Cartes indicateurs -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 rounded-3 p-2 p-md-3">
                                <i class="bi bi-egg text-primary fs-5 fs-md-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-2 ms-md-3">
                            <h6 class="card-title text-muted mb-1 small">Œufs collectés</h6>
                            <h4 class="mb-0 fs-5 fs-md-3">{{ number_format($totalOeufs) }}</h4>
                            <small class="text-success d-none d-md-inline">
                                <i class="bi bi-arrow-up"></i> Ce mois
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 rounded-3 p-2 p-md-3">
                                <i class="bi bi-graph-up text-success fs-5 fs-md-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-2 ms-md-3">
                            <h6 class="card-title text-muted mb-1 small">Taux de ponte</h6>
                            <h4 class="mb-0 fs-5 fs-md-3">{{ number_format($tauxPonteMoyen, 1) }}%</h4>
                            <small class="text-muted d-none d-md-inline">Moyenne mensuelle</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-10 rounded-3 p-2 p-md-3">
                                <i class="bi bi-basket text-warning fs-5 fs-md-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-2 ms-md-3">
                            <h6 class="card-title text-muted mb-1 small">Consommation</h6>
                            <h4 class="mb-0 fs-5 fs-md-3">{{ number_format($consommationTotale) }} kg</h4>
                            <small class="text-muted d-none d-md-inline">Aliments ce mois</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-danger bg-opacity-10 rounded-3 p-2 p-md-3">
                                <i class="bi bi-x-circle text-danger fs-5 fs-md-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-2 ms-md-3">
                            <h6 class="card-title text-muted mb-1 small">Mortalité</h6>
                            <h4 class="mb-0 fs-5 fs-md-3">{{ $mortaliteTotale }}</h4>
                            <small class="text-muted d-none d-md-inline">Poules ce mois</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Improved responsive charts layout with scrollable containers -->
    <!-- Graphiques -->
    <div class="row g-3">
        <!-- Évolution des œufs quotidienne -->
        <div class="col-12 col-xl-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 pb-0">
                    <h5 class="card-title mb-0 fs-6 fs-md-5">Évolution quotidienne des œufs - {{ $availableMonths[array_search($selectedMonth, array_column($availableMonths, 'value'))]['label_fr'] ?? date('F Y') }}</h5>
                    <small class="text-muted">Nombre d'œufs collectés chaque jour du mois</small>
                </div>
                <div class="card-body">
                    <!-- Adding scrollable container for charts -->
                    <div class="chart-container-scrollable" style="position: relative; height: 300px; overflow-x: auto; overflow-y: hidden;">
                        <div style="min-width: 600px; height: 100%;">
                            <canvas id="oeufsChart" style="height: 100%;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Consommation quotidienne -->
        <div class="col-12 col-xl-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 pb-0">
                    <h5 class="card-title mb-0 fs-6 fs-md-5">Consommation quotidienne - {{ $availableMonths[array_search($selectedMonth, array_column($availableMonths, 'value'))]['label_fr'] ?? date('F Y') }}</h5>
                    <small class="text-muted">Quantité d'aliments consommés chaque jour (en kg)</small>
                </div>
                <div class="card-body">
                    <!-- Adding scrollable container for charts -->
                    <div class="chart-container-scrollable" style="position: relative; height: 300px; overflow-x: auto; overflow-y: hidden;">
                        <div style="min-width: 600px; height: 100%;">
                            <canvas id="consommationChart" style="height: 100%;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Adding monthly charts section before annual charts -->
        <!-- Graphiques mensuels (12 derniers mois) -->
        <div class="col-12 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0 pb-0">
                    <h5 class="card-title mb-0 fs-6 fs-md-5">Évolution mensuelle (12 derniers mois)</h5>
                    <small class="text-muted">Comparaison des œufs et consommation d'aliments sur l'année glissante</small>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-lg-6 mb-3">
                            <h6 class="text-muted mb-3">Œufs collectés par mois</h6>
                            <div class="chart-container-scrollable" style="position: relative; height: 250px; overflow-x: auto; overflow-y: hidden;">
                                <div style="min-width: 600px; height: 100%;">
                                    <canvas id="oeufsMonthlyChart" style="height: 100%;"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 mb-3">
                            <h6 class="text-muted mb-3">Consommation d'aliments par mois</h6>
                            <div class="chart-container-scrollable" style="position: relative; height: 250px; overflow-x: auto; overflow-y: hidden;">
                                <div style="min-width: 600px; height: 100%;">
                                    <canvas id="consommationMonthlyChart" style="height: 100%;"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Adding annual charts section -->
        <!-- Graphiques annuels -->
        <div class="col-12 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0 pb-0">
                    <h5 class="card-title mb-0 fs-6 fs-md-5">Évolution annuelle {{ Carbon\Carbon::now()->year }}</h5>
                    <small class="text-muted">Comparaison mensuelle des œufs et consommation d'aliments</small>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-lg-6 mb-3">
                            <h6 class="text-muted mb-3">Œufs collectés par mois</h6>
                            <div class="chart-container-scrollable" style="position: relative; height: 250px; overflow-x: auto; overflow-y: hidden;">
                                <div style="min-width: 500px; height: 100%;">
                                    <canvas id="oeufsAnnuelChart" style="height: 100%;"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 mb-3">
                            <h6 class="text-muted mb-3">Consommation d'aliments par mois</h6>
                            <div class="chart-container-scrollable" style="position: relative; height: 250px; overflow-x: auto; overflow-y: hidden;">
                                <div style="min-width: 500px; height: 100%;">
                                    <canvas id="consommationAnnuelChart" style="height: 100%;"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Adding weekly charts section -->
        <!-- Graphiques hebdomadaires -->
        <div class="col-12 col-xl-8 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 pb-0">
                    <h5 class="card-title mb-0 fs-6 fs-md-5">Évolution hebdomadaire - {{ $availableMonths[array_search($selectedMonth, array_column($availableMonths, 'value'))]['label_fr'] ?? date('F Y') }}</h5>
                    <small class="text-muted">Données par semaine du mois sélectionné</small>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-md-6 mb-3">
                            <h6 class="text-muted mb-3">Œufs par semaine</h6>
                            <div class="chart-container-scrollable" style="position: relative; height: 200px; overflow-x: auto; overflow-y: hidden;">
                                <div style="min-width: 300px; height: 100%;">
                                    <canvas id="oeufsHebdoChart" style="height: 100%;"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <h6 class="text-muted mb-3">Consommation par semaine</h6>
                            <div class="chart-container-scrollable" style="position: relative; height: 200px; overflow-x: auto; overflow-y: hidden;">
                                <div style="min-width: 300px; height: 100%;">
                                    <canvas id="consommationHebdoChart" style="height: 100%;"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Répartition consommation -->
        <div class="col-12 col-xl-4 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 pb-0">
                    <h5 class="card-title mb-0 fs-6 fs-md-5">Répartition par aliment</h5>
                    <small class="text-muted">Pourcentage de consommation mensuelle</small>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="position: relative; height: 250px;">
                        <canvas id="repartitionChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Enhanced CSS for scrollable charts and better responsive design -->
<style>
.chart-container-scrollable {
    border: 1px solid #e9ecef;
    border-radius: 8px;
    background: #f8f9fa;
}

.chart-container-scrollable::-webkit-scrollbar {
    height: 8px;
}

.chart-container-scrollable::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.chart-container-scrollable::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 4px;
}

.chart-container-scrollable::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

@media (max-width: 768px) {
    .month-selector {
        width: 100%;
    }

    .month-selector form {
        width: 100%;
    }

    .month-selector select {
        flex: 1;
    }

    .chart-container-scrollable {
        height: 200px !important;
    }

    .chart-container-scrollable > div {
        min-width: 400px !important;
    }
}

@media (max-width: 576px) {
    .card-body {
        padding: 0.75rem !important;
    }

    .chart-container-scrollable {
        height: 180px !important;
    }

    .chart-container-scrollable > div {
        min-width: 350px !important;
    }
}

.month-selector .form-select {
    border: 2px solid #e9ecef;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.month-selector .form-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}
</style>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log("[v0] Dashboard loading started");

    const oeufsData = {
        labels: {!! json_encode($dataOeufs['labels']) !!},
        values: {!! json_encode($dataOeufs['values']) !!}
    };

    const consommationData = {
        labels: {!! json_encode($dataConsommation['labels']) !!},
        values: {!! json_encode($dataConsommation['values']) !!}
    };

    const repartitionData = {
        labels: {!! json_encode($dataRepartition['labels']) !!},
        values: {!! json_encode($dataRepartition['values']) !!}
    };

    const dataAnnuel = {!! json_encode($dataAnnuel) !!};
    const dataHebdomadaire = {!! json_encode($dataHebdomadaire) !!};
    const dataMensuel = {!! json_encode($dataMensuel) !!};

    console.log("[v0] Data loaded:", {
        oeufsData,
        consommationData,
        repartitionData,
        dataAnnuel,
        dataHebdomadaire,
        dataMensuel
    });

    function createDynamicCharts() {
        if (typeof Chart !== 'undefined') {
            console.log("[v0] Chart.js loaded, creating animated charts");
            createAnimatedCharts(oeufsData, consommationData, repartitionData, dataAnnuel, dataHebdomadaire, dataMensuel);
        } else {
            console.log("[v0] Chart.js not available, creating HTML graphs");
            createHtmlGraphs(oeufsData, consommationData, repartitionData);
        }
    }

    function createAnimatedCharts(oeufsData, consommationData, repartitionData, dataAnnuel, dataHebdomadaire, dataMensuel) {

        // Graphique œufs quotidien
        try {
            const oeufsCtx = document.getElementById('oeufsChart');
            if (oeufsCtx) {
                console.log("[v0] Creating daily eggs chart");
                new Chart(oeufsCtx, {
                    type: 'line',
                    data: {
                        labels: oeufsData.labels,
                        datasets: [{
                            label: 'Œufs collectés',
                            data: oeufsData.values,
                            borderColor: '#0d6efd',
                            backgroundColor: 'rgba(13, 110, 253, 0.1)',
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#0d6efd',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: { duration: 2000, easing: 'easeInOutQuart' },
                        interaction: { intersect: false, mode: 'index' },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                                callbacks: {
                                    label: function(context) {
                                        return `${context.parsed.y} œufs collectés le ${context.label}`;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: 'rgba(0, 0, 0, 0.1)' },
                                ticks: { callback: function(value) { return value + ' œufs'; } }
                            },
                            x: { grid: { display: false } }
                        }
                    }
                });
            } else {
                console.log("[v0] oeufsChart canvas not found");
            }
        } catch (error) {
            console.error("[v0] Error creating daily eggs chart:", error);
        }

        // Graphique consommation quotidienne
        try {
            const consommationCtx = document.getElementById('consommationChart');
            if (consommationCtx) {
                console.log("[v0] Creating daily consumption chart");
                new Chart(consommationCtx, {
                    type: 'bar',
                    data: {
                        labels: consommationData.labels,
                        datasets: [{
                            label: 'Consommation (kg)',
                            data: consommationData.values,
                            backgroundColor: '#ffc107',
                            borderColor: '#ffc107',
                            borderWidth: 1,
                            borderRadius: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: { duration: 1500, easing: 'easeOutBounce' },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                                callbacks: {
                                    label: function(context) {
                                        return `${context.parsed.y} kg d'aliments le ${context.label}`;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: 'rgba(0, 0, 0, 0.1)' },
                                ticks: { callback: function(value) { return value + ' kg'; } }
                            },
                            x: { grid: { display: false } }
                        }
                    }
                });
            } else {
                console.log("[v0] consommationChart canvas not found");
            }
        } catch (error) {
            console.error("[v0] Error creating daily consumption chart:", error);
        }

        try {
            const oeufsMonthlyCtx = document.getElementById('oeufsMonthlyChart');
            if (oeufsMonthlyCtx && dataMensuel && dataMensuel.oeufs) {
                console.log("[v0] Creating monthly eggs chart");
                new Chart(oeufsMonthlyCtx, {
                    type: 'line',
                    data: {
                        labels: dataMensuel.oeufs.labels,
                        datasets: [{
                            label: 'Œufs par mois',
                            data: dataMensuel.oeufs.values,
                            borderColor: '#6f42c1',
                            backgroundColor: 'rgba(111, 66, 193, 0.1)',
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#6f42c1',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return `${context.parsed.y} œufs en ${context.label}`;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: { beginAtZero: true, ticks: { callback: function(value) { return value + ' œufs'; } } },
                            x: { grid: { display: false } }
                        }
                    }
                });
            } else {
                console.log("[v0] oeufsMonthlyChart canvas not found or data missing");
            }
        } catch (error) {
            console.error("[v0] Error creating monthly eggs chart:", error);
        }

        try {
            const consommationMonthlyCtx = document.getElementById('consommationMonthlyChart');
            if (consommationMonthlyCtx && dataMensuel && dataMensuel.consommation) {
                console.log("[v0] Creating monthly consumption chart");
                new Chart(consommationMonthlyCtx, {
                    type: 'bar',
                    data: {
                        labels: dataMensuel.consommation.labels,
                        datasets: [{
                            label: 'Consommation par mois',
                            data: dataMensuel.consommation.values,
                            backgroundColor: '#fd7e14',
                            borderColor: '#fd7e14',
                            borderWidth: 1,
                            borderRadius: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return `${context.parsed.y} kg en ${context.label}`;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: { beginAtZero: true, ticks: { callback: function(value) { return value + ' kg'; } } },
                            x: { grid: { display: false } }
                        }
                    }
                });
            } else {
                console.log("[v0] consommationMonthlyChart canvas not found or data missing");
            }
        } catch (error) {
            console.error("[v0] Error creating monthly consumption chart:", error);
        }

        try {
            const oeufsAnnuelCtx = document.getElementById('oeufsAnnuelChart');
            if (oeufsAnnuelCtx && dataAnnuel && dataAnnuel.oeufs) {
                console.log("[v0] Creating annual eggs chart");
                new Chart(oeufsAnnuelCtx, {
                    type: 'line',
                    data: {
                        labels: dataAnnuel.oeufs.labels,
                        datasets: [{
                            label: 'Œufs par mois',
                            data: dataAnnuel.oeufs.values,
                            borderColor: '#198754',
                            backgroundColor: 'rgba(25, 135, 84, 0.1)',
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#198754',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 5
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return `${context.parsed.y} œufs en ${context.label}`;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: { beginAtZero: true, ticks: { callback: function(value) { return value + ' œufs'; } } },
                            x: { grid: { display: false } }
                        }
                    }
                });
            } else {
                console.log("[v0] oeufsAnnuelChart canvas not found or data missing");
            }
        } catch (error) {
            console.error("[v0] Error creating annual eggs chart:", error);
        }

        try {
            const consommationAnnuelCtx = document.getElementById('consommationAnnuelChart');
            if (consommationAnnuelCtx && dataAnnuel && dataAnnuel.consommation) {
                console.log("[v0] Creating annual consumption chart");
                new Chart(consommationAnnuelCtx, {
                    type: 'bar',
                    data: {
                        labels: dataAnnuel.consommation.labels,
                        datasets: [{
                            label: 'Consommation par mois',
                            data: dataAnnuel.consommation.values,
                            backgroundColor: '#dc3545',
                            borderColor: '#dc3545',
                            borderWidth: 1,
                            borderRadius: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return `${context.parsed.y} kg en ${context.label}`;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: { beginAtZero: true, ticks: { callback: function(value) { return value + ' kg'; } } },
                            x: { grid: { display: false } }
                        }
                    }
                });
            } else {
                console.log("[v0] consommationAnnuelChart canvas not found or data missing");
            }
        } catch (error) {
            console.error("[v0] Error creating annual consumption chart:", error);
        }

        try {
            const oeufsHebdoCtx = document.getElementById('oeufsHebdoChart');
            if (oeufsHebdoCtx && dataHebdomadaire && dataHebdomadaire.oeufs) {
                console.log("[v0] Creating weekly eggs chart");
                new Chart(oeufsHebdoCtx, {
                    type: 'doughnut',
                    data: {
                        labels: dataHebdomadaire.oeufs.labels,
                        datasets: [{
                            data: dataHebdomadaire.oeufs.values,
                            backgroundColor: ['#0d6efd', '#198754', '#ffc107', '#dc3545', '#6f42c1'],
                            borderColor: '#ffffff',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom', labels: { padding: 10, usePointStyle: true } },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return `${context.label}: ${context.parsed} œufs`;
                                    }
                                }
                            }
                        }
                    }
                });
            } else {
                console.log("[v0] oeufsHebdoChart canvas not found or data missing");
            }
        } catch (error) {
            console.error("[v0] Error creating weekly eggs chart:", error);
        }

        try {
            const consommationHebdoCtx = document.getElementById('consommationHebdoChart');
            if (consommationHebdoCtx && dataHebdomadaire && dataHebdomadaire.consommation) {
                console.log("[v0] Creating weekly consumption chart");
                new Chart(consommationHebdoCtx, {
                    type: 'bar',
                    data: {
                        labels: dataHebdomadaire.consommation.labels,
                        datasets: [{
                            label: 'Consommation par semaine',
                            data: dataHebdomadaire.consommation.values,
                            backgroundColor: '#6f42c1',
                            borderColor: '#6f42c1',
                            borderWidth: 1,
                            borderRadius: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return `${context.parsed.y} kg pour la ${context.label}`;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: { beginAtZero: true, ticks: { callback: function(value) { return value + ' kg'; } } },
                            x: { grid: { display: false } }
                        }
                    }
                });
            } else {
                console.log("[v0] consommationHebdoChart canvas not found or data missing");
            }
        } catch (error) {
            console.error("[v0] Error creating weekly consumption chart:", error);
        }

        // Graphique répartition (inchangé)
        try {
            const repartitionCtx = document.getElementById('repartitionChart');
            if (repartitionCtx) {
                console.log("[v0] Creating distribution chart");
                new Chart(repartitionCtx, {
                    type: 'doughnut',
                    data: {
                        labels: repartitionData.labels,
                        datasets: [{
                            data: repartitionData.values,
                            backgroundColor: ['#0d6efd', '#198754', '#ffc107', '#dc3545', '#6f42c1'],
                            borderColor: '#ffffff',
                            borderWidth: 3,
                            hoverBorderWidth: 5,
                            hoverOffset: 10
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: { animateRotate: true, duration: 2000 },
                        plugins: {
                            legend: { position: 'bottom', labels: { padding: 20, usePointStyle: true, font: { size: 12 } } },
                            tooltip: {
                                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                                callbacks: {
                                    label: function(context) {
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const percentage = ((context.parsed / total) * 100).toFixed(1);
                                        return `${context.label}: ${percentage}% (${context.parsed}kg)`;
                                    }
                                }
                            }
                        },
                        cutout: '60%'
                    }
                });
            } else {
                console.log("[v0] repartitionChart canvas not found");
            }
        } catch (error) {
            console.error("[v0] Error creating distribution chart:", error);
        }

        console.log("[v0] All charts creation completed");
    }


    function initializeDashboard() {
        console.log("[v0] Initializing dashboard");
        createDynamicCharts();

        // Add loading animation
        document.querySelectorAll('canvas').forEach(canvas => {
            canvas.style.opacity = '0';
            setTimeout(() => {
                canvas.style.transition = 'opacity 0.5s ease-in-out';
                canvas.style.opacity = '1';
            }, 500);
        });

        console.log("[v0] Dashboard initialization completed");
    }

    // Load Chart.js and initialize
    if (typeof Chart !== 'undefined') {
        console.log("[v0] Chart.js already loaded");
        initializeDashboard();
    } else {
        console.log("[v0] Loading Chart.js from CDN");
        const script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.min.js';
        script.onload = () => {
            console.log("[v0] Chart.js loaded successfully");
            initializeDashboard();
        };
        script.onerror = () => {
            console.error("[v0] Failed to load Chart.js, using HTML graphs");
            createHtmlGraphs(oeufsData, consommationData, repartitionData);
        };
        document.head.appendChild(script);
    }
});
</script>
@endpush
@endsection
