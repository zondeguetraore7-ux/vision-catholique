@extends('layouts.app')

@section('content')
<h2 class="mb-4">Nouveau Fournisseur</h2>

<div class="card shadow-sm p-4">
    <form action="{{ route('suppliers.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Nom</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Personne de contact</label>
                <input type="text" name="contact_name" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>Téléphone</label>
                <input type="text" name="phone" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>Adresse</label>
                <input type="text" name="address" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>NIF / RCCM</label>
                <input type="text" name="tax_id" class="form-control">
            </div>
            <div class="col-md-12 mb-3">
                <label>Notes</label>
                <textarea name="notes" class="form-control"></textarea>
            </div>
        </div>
        <button class="btn btn-success">Enregistrer</button>
        <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection