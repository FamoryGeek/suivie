@extends('layouts.app')

@section('title', 'Entrées d\'Aliments')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-plus-circle me-2"></i>Entrées d'Aliments</h1>
    <a href="{{ route('feed-entries.create') }}" class="btn btn-success">
        <i class="bi bi-plus-lg me-1"></i>
        Nouvelle entrée
    </a>
</div>

@if($feedEntries->count() > 0)
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-success">
                        <tr>
                            <th>Date</th>
                            <th>Aliment</th>
                            <th>Quantité</th>
                            <th>Fournisseur</th>
                            <th>Notes</th>
                            <th width="120">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($feedEntries as $entry)
                            <tr>
                                <td>
                                    <strong>{{ \Carbon\Carbon::parse($entry->date)->format('d/m/Y') }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ $entry->feed->nom }}</span>
                                </td>
                                <td>
                                    <span class="text-success fw-bold">
                                        +{{ number_format($entry->quantite, 2) }} {{ $entry->feed->unite }}
                                    </span>
                                </td>
                                <td>{{ $entry->fournisseur ?: '-' }}</td>
                                <td>
                                    @if($entry->notes)
                                        <span class="text-muted" title="{{ $entry->notes }}">
                                            {{ Str::limit($entry->notes, 30) }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('feed-entries.edit', $entry) }}" 
                                           class="btn btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('feed-entries.destroy', $entry) }}" 
                                              method="POST" 
                                              class="d-inline"
                                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette entrée ?')">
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

    @if($feedEntries->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $feedEntries->links() }}
        </div>
    @endif
@else
    <div class="text-center py-5">
        <i class="bi bi-inbox display-1 text-muted"></i>
        <h3 class="mt-3 text-muted">Aucune entrée enregistrée</h3>
        <p class="text-muted">Commencez par enregistrer votre première entrée d'aliment.</p>
        <a href="{{ route('feed-entries.create') }}" class="btn btn-success">
            <i class="bi bi-plus-lg me-1"></i>
            Nouvelle entrée
        </a>
    </div>
@endif
@endsection
