@extends('layouts.app')

@section('content')
<h2 class="mb-4">Nouvelle Facture</h2>

<div class="card shadow-sm p-4">
    <form action="{{ route('invoices.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Numéro de facture</label>
                <input type="text" name="invoice_number" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Fournisseur</label>
                <select name="supplier_id" class="form-select" required>
                    <option value="">-- Choisir --</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label>Date de facture</label>
                <input type="date" name="invoice_date" class="form-control" required value="{{ date('Y-m-d') }}">
            </div>
            <div class="col-md-6 mb-3">
                <label>Date d'échéance</label>
                <input type="date" name="due_date" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>Montant (FCFA)</label>
                <input type="number" step="0.01" name="amount" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Catégorie</label>
                <input type="text" name="category" class="form-control" placeholder="Ex: Entretien, Travaux, Fournitures">
            </div>
            <div class="col-md-12 mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control"></textarea>
            </div>
            <div class="col-md-6 mb-3">
                <label>Compte de paiement prévu</label>
                <select name="account_id" class="form-select">
                    <option value="">-- Aucun --</option>
                    @foreach($accounts as $account)
                        <option value="{{ $account->id }}">{{ $account->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <button class="btn btn-success">Enregistrer</button>
        <a href="{{ route('invoices.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection