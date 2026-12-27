@extends('layouts.app')

@section('content')
<h2 class="mb-4">Enregistrer un nouveau don</h2>

<div class="card shadow-sm p-4">
    <form action="{{ route('donations.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-control" required value="{{ old('date', date('Y-m-d')) }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Type de don</label>
                <select name="type" class="form-select" required>
                    <option value="offrande_messe">Offrande de messe</option>
                    <option value="dime">Dîme</option>
                    <option value="don_special">Don spécial</option>
                    <option value="charite">Charité</option>
                    <option value="autre">Autre</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Montant (FCFA)</label>
                <input type="number" step="0.01" name="amount" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Compte de destination</label>
                <select name="account_id" class="form-select" required>
                    @foreach($accounts as $account)
                        <option value="{{ $account->id }}">{{ $account->name }} ({{ number_format($account->current_balance, 0, ',', ' ') }} FCFA)</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Nom du donateur (facultatif)</label>
                <input type="text" name="donor_name" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Téléphone (facultatif)</label>
                <input type="text" name="donor_phone" class="form-control">
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label">Intention de messe (facultatif)</label>
                <input type="text" name="mass_intention" class="form-control">
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control"></textarea>
            </div>
        </div>
        <button type="submit" class="btn btn-success">Enregistrer le don</button>
        <a href="{{ route('donations.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection