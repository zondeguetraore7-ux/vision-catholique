@extends('layouts.app')

@section('content')
<h2 class="mb-4">Modifier le don</h2>

<div class="card shadow-sm p-4">
    <form action="{{ route('donations.update', $donation) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-control" required value="{{ $donation->date }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Type de don</label>
                <select name="type" class="form-select" required>
                    @foreach(['offrande_messe','dime','don_special','charite','autre'] as $type)
                        <option value="{{ $type }}" {{ $donation->type == $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Montant (FCFA)</label>
                <input type="number" step="0.01" name="amount" class="form-control" required value="{{ $donation->amount }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Compte de destination</label>
                <select name="account_id" class="form-select" required>
                    @foreach($accounts as $account)
                        <option value="{{ $account->id }}" {{ $donation->account_id == $account->id ? 'selected' : '' }}>{{ $account->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Nom du donateur</label>
                <input type="text" name="donor_name" class="form-control" value="{{ $donation->donor_name }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Téléphone</label>
                <input type="text" name="donor_phone" class="form-control" value="{{ $donation->donor_phone }}">
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label">Intention de messe</label>
                <input type="text" name="mass_intention" class="form-control" value="{{ $donation->mass_intention }}">
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control">{{ $donation->notes }}</textarea>
            </div>
        </div>
        <button type="submit" class="btn btn-success">Mettre à jour</button>
        <a href="{{ route('donations.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection