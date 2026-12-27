@extends('layouts.app')

@section('content')
<h2 class="mb-4">Modifier le Compte</h2>

<div class="card shadow-sm p-4">
    <form action="{{ route('accounts.update', $account) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Nom du compte</label>
                <input type="text" name="name" class="form-control" required value="{{ $account->name }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Type</label>
                <select name="type" class="form-select" required>
                    @foreach(['caisse','banque','epargne','placement'] as $type)
                        <option value="{{ $type }}" {{ $account->type == $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Numéro de compte</label>
                <input type="text" name="account_number" class="form-control" value="{{ $account->account_number }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Statut</label>
                <select name="is_active" class="form-select">
                    <option value="1" {{ $account->is_active ? 'selected' : '' }}>Actif</option>
                    <option value="0" {{ !$account->is_active ? 'selected' : '' }}>Inactif</option>
                </select>
            </div>
        </div>
        <button type="submit" class="btn btn-success">Mettre à jour</button>
        <a href="{{ route('accounts.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection