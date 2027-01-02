@extends('layouts.app')

@section('content')
<h2 class="mb-4">Tableau de Bord</h2>

{{-- 4 cartes sur la première ligne --}}
<div class="row mb-3">
    <div class="col-md-3 mb-3">
        <div class="card text-white shadow-sm h-100" style="background-color:#2f6fed;">
            <div class="card-body text-center">
                <h6 class="card-title">Total des dons enregistrés</h6>
                <h3 class="fw-bold">{{ number_format($totalDonations, 0, ',', ' ') }} FCFA</h3>
                <small>{{ $totalDonationsCount }} don(s) au total</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white shadow-sm h-100" style="background-color:#5aa350;">
            <div class="card-body text-center">
                <h6 class="card-title">Autres recettes</h6>
                <h3 class="fw-bold">{{ number_format($totalOtherIncomes, 0, ',', ' ') }} FCFA</h3>
                <small>Transactions de type recette</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white shadow-sm h-100" style="background-color:#e69138;">
            <div class="card-body text-center">
                <h6 class="card-title">Total Entrée</h6>
                <h3 class="fw-bold">{{ number_format($totalIncomes, 0, ',', ' ') }} FCFA</h3>
                <small>Total dons + autres recettes</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white shadow-sm h-100" style="background-color:#e02020;">
            <div class="card-body text-center">
                <h6 class="card-title">Total dépense</h6>
                <h3 class="fw-bold">{{ number_format($totalExpenses, 0, ',', ' ') }} FCFA</h3>
                <small>Transactions de type dépense</small>
            </div>
        </div>
    </div>
</div>

{{-- Carte Solde Global centrée --}}
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card text-white shadow-sm" style="background-color:#000;">
            <div class="card-body text-center">
                <h5 class="card-title">Solde Global des Comptes</h5>
                <h2 class="fw-bold">{{ number_format($totalAccountsBalance, 0, ',', ' ') }} FCFA</h2>
                <small>Toutes caisses + banques + autres comptes</small>
            </div>
        </div>
    </div>
</div>
@endsection