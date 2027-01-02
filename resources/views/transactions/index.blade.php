@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h2>Transactions (Recettes & Dépenses)</h2>

    <div class="d-flex gap-2 align-items-center">
        {{-- Liste déroulante Transactions --}}
        <div class="dropdown">
            <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                Transactions
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('transactions.index') }}">Nouvelle transaction</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><h6 class="dropdown-header">Détail transaction</h6></li>
                <li><a class="dropdown-item" href="{{ route('transactions.index', ['type' => 'depense']) }}">Dépenses</a></li>
                <li><a class="dropdown-item" href="{{ route('transactions.index', ['type' => 'recette']) }}">Recettes</a></li>
            </ul>
        </div>

        @if(in_array(Auth::user()->role, ['econome', 'tresorier']))
            <a href="{{ route('transactions.create') }}" class="btn btn-primary">+ Nouvelle transaction</a>
        @endif

        <a href="{{ route('transactions.export.excel') }}" class="btn btn-success">📊 Exporter Excel</a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

{{-- Barre de recherche --}}
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('transactions.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Recherche</label>
                <input type="text" name="search" class="form-control" placeholder="Catégorie ou description..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Type</label>
                <select name="type" class="form-select">
                    <option value="">Tous</option>
                    <option value="depense" {{ request('type') === 'depense' ? 'selected' : '' }}>Dépenses</option>
                    <option value="recette" {{ request('type') === 'recette' ? 'selected' : '' }}>Recettes</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Du</label>
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Au</label>
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Rechercher</button>
            </div>
        </form>
        @if(request()->anyFilled(['search', 'type', 'date_from', 'date_to']))
            <div class="mt-2">
                <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-secondary">Réinitialiser les filtres</a>
            </div>
        @endif
    </div>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Catégorie</th>
                    <th>Description</th>
                    <th>Montant</th>
                    <th>Compte</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->date }}</td>
                    <td>
                        @if($transaction->type === 'recette')
                            <span class="badge bg-success">Recette</span>
                        @else
                            <span class="badge bg-danger">Dépense</span>
                        @endif
                    </td>
                    <td>{{ $transaction->category }}</td>
                    <td>{{ $transaction->description }}</td>
                    <td class="fw-bold {{ $transaction->type === 'recette' ? 'text-success' : 'text-danger' }}">
                        {{ $transaction->type === 'recette' ? '+' : '-' }} {{ number_format($transaction->amount, 0, ',', ' ') }} FCFA
                    </td>
                    <td>{{ $transaction->account->name }}</td>
                    <td>
                        @if(in_array(Auth::user()->role, ['econome', 'tresorier']))
                            <a href="{{ route('transactions.edit', $transaction) }}" class="btn btn-sm btn-warning">Modifier</a>
                            <form action="{{ route('transactions.destroy', $transaction) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette transaction ?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Supprimer</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">Aucune transaction enregistrée.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $transactions->links() }}
</div>
@endsection