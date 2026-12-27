@extends('layouts.app')

@section('content')
<h2 class="mb-4">Nouvelle Transaction</h2>

<div class="card shadow-sm p-4">
    <form action="{{ route('transactions.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-control" required value="{{ date('Y-m-d') }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Type d'opération</label>
                <select name="type" class="form-select" required>
                    <option value="depense">Dépense</option>
                    <option value="recette">Recette</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Catégorie</label>
                <input type="text" name="category" class="form-control" placeholder="Ex: Salaires, Entretien, Culte, Charité" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Montant (FCFA)</label>
                <input type="number" step="0.01" name="amount" class="form-control" required>
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label">Description</label>
                <input type="text" name="description" class="form-control" required>
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label">Compte concerné</label>
                <select name="account_id" class="form-select" required>
                    @foreach($accounts as $account)
                        <option value="{{ $account->id }}">{{ $account->name }} ({{ number_format($account->current_balance, 0, ',', ' ') }} FCFA)</option>
                    @endforeach
                </select>
            </div>
        </div>
        <button type="submit" class="btn btn-success">Enregistrer</button>
        <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection