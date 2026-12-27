@extends('layouts.app')

@section('content')
<h2 class="mb-4">Modifier le Fournisseur</h2>

<div class="card shadow-sm p-4">
    <form action="{{ route('suppliers.update', $supplier) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Nom</label>
                <input type="text" name="name" class="form-control" required value="{{ $supplier->name }}">
            </div>
            <div class="col-md-6 mb-3">
                <label>Personne de contact</label>
                <input type="text" name="contact_name" class="form-control" value="{{ $supplier->contact_name }}">
            </div>
            <div class="col-md-6 mb-3">
                <label>Téléphone</label>
                <input type="text" name="phone" class="form-control" value="{{ $supplier->phone }}">
            </div>
            <div class="col-md-6 mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ $supplier->email }}">
            </div>
            <div class="col-md-6 mb-3">
                <label>Adresse</label>
                <input type="text" name="address" class="form-control" value="{{ $supplier->address }}">
            </div>
            <div class="col-md-6 mb-3">
                <label>NIF / RCCM</label>
                <input type="text" name="tax_id" class="form-control" value="{{ $supplier->tax_id }}">
            </div>
            <div class="col-md-12 mb-3">
                <label>Notes</label>
                <textarea name="notes" class="form-control">{{ $supplier->notes }}</textarea>
            </div>
            <div class="col-md-6 mb-3">
                <label>Statut</label>
                <select name="is_active" class="form-select">
                    <option value="1" {{ $supplier->is_active ? 'selected' : '' }}>Actif</option>
                    <option value="0" {{ !$supplier->is_active ? 'selected' : '' }}>Inactif</option>
                </select>
            </div>
        </div>
        <button class="btn btn-success">Mettre à jour</button>
        <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection