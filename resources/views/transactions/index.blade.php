@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Transactions (Recettes & Dépenses)</h2>
    @if(in_array(Auth::user()->role, ['econome', 'tresorier']))
        <a href="{{ route('transactions.create') }}" class="btn btn-primary">+ Nouvelle transaction</a>
    @endif
<a href="{{ route('transactions.export.excel') }}" class="btn btn-success">📊 Exporter Excel</a>    
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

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