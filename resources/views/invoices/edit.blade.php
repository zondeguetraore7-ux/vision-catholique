@extends('layouts.app')

@section('content')
<h2 class="mb-4">Modifier la Facture</h2>

<div class="card shadow-sm p-4">
    <form action="{{ route('invoices.update', $invoice) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Numéro de facture</label>
                <input type="text" name="invoice_number" class="form-control" required value="{{ $invoice->invoice_number }}">
            </div>
            <div class="col-md-6 mb-3">
                <label>Fournisseur</label>
                <select name="supplier_id" class="form-select" required>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" {{ $invoice->supplier_id == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label>Date de facture</label>
                <input type="date" name="invoice_date" class="form-control" required value="{{ $invoice->invoice_date }}">
            </div>
            <div class="col-md-6 mb-3">
                <label>Date d'échéance</label>
                <input type="date" name="due_date" class="form-control" value="{{ $invoice->due_date }}">
            </div>
            <div class="col-md-6 mb-3">
                <label>Montant (FCFA)</label>
                <input type="number" step="0.01" name="amount" class="form-control" required value="{{ $invoice->amount }}">
            </div>
            <div class="col-md-6 mb-3">
                <label>Statut</label>
                <select name="status" class="form-select" required>
                    <option value="unpaid" {{ $invoice->status === 'unpaid' ? 'selected' : '' }}>Non payée</option>
                    <option value="partial" {{ $invoice->status === 'partial' ? 'selected' : '' }}>Partielle</option>
                    <option value="paid" {{ $invoice->status === 'paid' ? 'selected' : '' }}>Payée</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label>Catégorie</label>
                <input type="text" name="category" class="form-control" value="{{ $invoice->category }}">
            </div>
            <div class="col-md-12 mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control">{{ $invoice->description }}</textarea>
            </div>
            <div class="col-md-6 mb-3">
                <label>Compte</label>
                <select name="account_id" class="form-select">
                    <option value="">-- Aucun --</option>
                    @foreach($accounts as $account)
                        <option value="{{ $account->id }}" {{ $invoice->account_id == $account->id ? 'selected' : '' }}>{{ $account->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <button class="btn btn-success">Mettre à jour</button>
        <a href="{{ route('invoices.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection