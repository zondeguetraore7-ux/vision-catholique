@extends('layouts.app')

@section('content')
<h2 class="mb-4">Nouveau Compte</h2>

<div class="card shadow-sm p-4">
    <form action="{{ route('accounts.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Nom du compte</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Type</label>
                <select name="type" class="form-select" required>
                    <option value="caisse">Caisse (Espèces)</option>
                    <option value="banque">Banque</option>
                    <option value="epargne">Épargne</option>
                    <option value="placement">Placement</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Numéro de compte (facultatif)</label>
                <input type="text" name="account_number" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Solde initial (FCFA)</label>
                <input type="number" step="0.01" name="initial_balance" class="form-control" required value="0">
            </div>
        </div>
        <button type="submit" class="btn btn-success">Créer le compte</button>
        <a href="{{ route('accounts.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection