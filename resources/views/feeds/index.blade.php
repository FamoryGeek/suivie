@extends('layouts.app')

@section('title', 'Gestion des Aliments')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-bag-fill me-2"></i>Gestion des Aliments</h1>
    <a href="{{ route('feeds.create') }}" class="btn btn-success">
        <i class="bi bi-plus-lg me-1"></i>
        Ajouter un aliment
    </a>
</div>

@if($feeds->count() > 0)
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-success">
                        <tr>
                            <th>Nom</th>
                            <th>Unité</th>
                            <th>Stock actuel</th>
                            <th>Statut</th>
                            <th width="150">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($feeds as $feed)
                            <tr class="
                                @if($feed->stock < 20) stock-critical
                                @elseif($feed->stock < 50) stock-low
                                @endif
                            ">
                                <td>
                                    <strong>{{ $feed->nom }}</strong>
                                </td>
                                <td>{{ $feed->unite }}</td>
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
                                    @if($feed->stock < 20)
                                        <span class="badge bg-danger">
                                            <i class="bi bi-exclamation-triangle me-1"></i>
                                            Stock critique
                                        </span>
                                    @elseif($feed->stock < 50)
                                        <span class="badge bg-warning text-dark">
                                            <i class="bi bi-exclamation-circle me-1"></i>
                                            Stock faible
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle me-1"></i>
                                            Stock OK
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('feeds.edit', $feed) }}" 
                                           class="btn btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('feeds.destroy', $feed) }}" 
                                              method="POST" 
                                              class="d-inline"
                                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet aliment ?')">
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

    @if($feeds->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $feeds->links() }}
        </div>
    @endif
@else
    <div class="text-center py-5">
        <i class="bi bi-bag-x display-1 text-muted"></i>
        <h3 class="mt-3 text-muted">Aucun aliment enregistré</h3>
        <p class="text-muted">Commencez par ajouter votre premier aliment.</p>
        <a href="{{ route('feeds.create') }}" class="btn btn-success">
            <i class="bi bi-plus-lg me-1"></i>
            Ajouter un aliment
        </a>
    </div>
@endif
@endsection
