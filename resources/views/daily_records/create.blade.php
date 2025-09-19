@extends('layouts.app')

@section('title', 'Nouvelle Saisie Quotidienne')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="bi bi-plus-circle me-2"></i>
                    Nouvelle saisie quotidienne
                </h4>
            </div>
            <div class="card-body">
                <form action="{{ route('daily-records.store') }}" method="POST" id="dailyRecordForm">
                    @csrf

                    <!-- Informations générales -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <label for="date" class="form-label">Date *</label>
                            <input type="date"
                                   class="form-control @error('date') is-invalid @enderror"
                                   id="date"
                                   name="date"
                                   value="{{ old('date', date('Y-m-d')) }}"
                                   required>
                            @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="nombre_poules" class="form-label">Nombre de poules</label>
                            <input type="number"
                                   class="form-control"
                                   id="nombre_poules"
                                   value="{{ $nombrePoules }}"
                                   disabled>
                            <!-- Champ caché pour l’envoyer au backend -->
                            <input type="hidden" name="nombre_poules" value="{{ $nombrePoules }}">
                        </div>

                        <div class="col-md-3">
                            <label for="oeufs_collectes" class="form-label">Œufs collectés *</label>
                            <input type="number"
                                   class="form-control @error('oeufs_collectes') is-invalid @enderror"
                                   id="oeufs_collectes"
                                   name="oeufs_collectes"
                                   value="{{ old('oeufs_collectes') }}"
                                   min="0"
                                   required>
                            @error('oeufs_collectes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="mortalite" class="form-label">Mortalité</label>
                            <input type="number"
                                   class="form-control @error('mortalite') is-invalid @enderror"
                                   id="mortalite"
                                   name="mortalite"
                                   value="{{ old('mortalite', 0) }}"
                                   min="0">
                            @error('mortalite')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Consommation d'aliments -->
                    <div class="mb-4">
                        <h5 class="mb-3">
                            <i class="bi bi-bag-fill me-2"></i>
                            Consommation d'aliments
                        </h5>

                        @if($feeds->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Aliment</th>
                                            <th>Stock disponible</th>
                                            <th>Quantité utilisée</th>
                                            <th>Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($feeds as $feed)
                                            <tr>
                                                <td>
                                                    <strong>{{ $feed->nom }}</strong>
                                                    <br>
                                                    <small class="text-muted">{{ $feed->unite }}</small>
                                                </td>
                                                <td>
                                                    <span class="badge
                                                        @if($feed->stock < 20) bg-danger
                                                        @elseif($feed->stock < 50) bg-warning text-dark
                                                        @else bg-success
                                                        @endif
                                                    ">
                                                        {{ number_format($feed->stock, 2) }} {{ $feed->unite }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <input type="number"
                                                           class="form-control feed-quantity"
                                                           name="feeds[{{ $feed->id }}]"
                                                           value="{{ old('feeds.' . $feed->id, 0) }}"
                                                           step="0.01"
                                                           min="0"
                                                           max="{{ $feed->stock }}"
                                                           data-feed-id="{{ $feed->id }}"
                                                           data-stock="{{ $feed->stock }}"
                                                           data-unit="{{ $feed->unite }}">
                                                </td>
                                                <td>
                                                    <span class="stock-status" id="status-{{ $feed->id }}">
                                                        <i class="bi bi-check-circle text-success"></i>
                                                        OK
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="table-light">
                                        <tr>
                                            <th colspan="2">Consommation totale :</th>
                                            <th>
                                                <span id="totalConsumption" class="text-primary fw-bold">0.00 kg</span>
                                            </th>
                                            <th></th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                Aucun aliment disponible. Veuillez d'abord ajouter des aliments.
                            </div>
                        @endif
                    </div>

                    <!-- Observations -->
                    <div class="mb-4">
                        <label for="observations" class="form-label">Observations</label>
                        <textarea class="form-control @error('observations') is-invalid @enderror"
                                  id="observations"
                                  name="observations"
                                  rows="3">{{ old('observations') }}</textarea>
                        @error('observations')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-lg me-1"></i>
                            Enregistrer
                        </button>
                        <a href="{{ route('daily-records.index') }}" class="btn btn-secondary">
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const feedInputs = document.querySelectorAll('.feed-quantity');
    const totalElement = document.getElementById('totalConsumption');

    function updateTotal() {
        let total = 0;

        feedInputs.forEach(input => {
            const quantity = parseFloat(input.value) || 0;
            const stock = parseFloat(input.dataset.stock);
            const feedId = input.dataset.feedId;
            const statusElement = document.getElementById(`status-${feedId}`);

            // Vérifier si la quantité dépasse le stock
            if (quantity > stock) {
                statusElement.innerHTML = '<i class="bi bi-exclamation-triangle text-danger"></i> Stock insuffisant';
                input.classList.add('is-invalid');
            } else {
                statusElement.innerHTML = '<i class="bi bi-check-circle text-success"></i> OK';
                input.classList.remove('is-invalid');
            }

            // Ajouter à la consommation totale (convertir tout en kg)
            const unit = input.dataset.unit;
            if (unit === 'g') {
                total += quantity / 1000;
            } else {
                total += quantity;
            }
        });

        totalElement.textContent = total.toFixed(2) + ' kg';
    }

    // Écouter les changements
    feedInputs.forEach(input => {
        input.addEventListener('input', updateTotal);
    });

    // Calculer au chargement
    updateTotal();

    // Vérif stock avant submit
    document.getElementById('dailyRecordForm').addEventListener('submit', function(e) {
        let hasError = false;

        feedInputs.forEach(input => {
            const quantity = parseFloat(input.value) || 0;
            const stock = parseFloat(input.dataset.stock);

            if (quantity > stock) {
                hasError = true;
            }
        });

        if (hasError) {
            e.preventDefault();
            alert('Erreur : Certaines quantités dépassent le stock disponible.');
        }
    });
});
</script>
@endpush
