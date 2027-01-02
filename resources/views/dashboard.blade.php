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
<div class="row justify-content-center mb-4">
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

{{-- Répartition et derniers dons --}}
<div class="row">
    <div class="col-md-5 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">Répartition des Dons par Type</div>
            <ul class="list-group list-group-flush">
                @forelse($donationsByType as $type => $total)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="text-capitalize">{{ str_replace('_', ' ', $type) }}</span>
                        <span class="badge bg-primary rounded-pill">{{ number_format($total, 0, ',', ' ') }} FCFA</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted text-center">Aucun don</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="col-md-7 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold d-flex justify-content-between">
                <span>Derniers Dons</span>
                <a href="{{ route('donations.index') }}" class="text-decoration-none">Voir tout</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Montant</th>
                            <th>Donateur</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentDonations as $don)
                        <tr>
                            <td>{{ $don->date }}</td>
                            <td>{{ $don->type }}</td>
                            <td class="fw-bold">{{ number_format($don->amount, 0, ',', ' ') }} FCFA</td>
                            <td>{{ $don->donor_name ?? 'Anonyme' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted">Aucun don</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection