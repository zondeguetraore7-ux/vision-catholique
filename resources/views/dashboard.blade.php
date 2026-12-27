@extends('layouts.app')

@section('content')
<h2 class="mb-4">Tableau de Bord</h2>

<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card bg-primary text-white shadow-sm h-100">
            <div class="card-body">
                <h6 class="card-title">Total des Dons Enregistrés</h6>
                <h3 class="fw-bold">{{ number_format($totalDonations, 0, ',', ' ') }} FCFA</h3>
                <small>{{ $totalDonationsCount }} don(s) au total</small>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card bg-success text-white shadow-sm h-100">
            <div class="card-body">
                <h6 class="card-title">Solde Global des Comptes</h6>
                <h3 class="fw-bold">{{ number_format($totalAccountsBalance, 0, ',', ' ') }} FCFA</h3>
                <small>Toutes caisses et banques confondues</small>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card bg-danger text-white shadow-sm h-100">
            <div class="card-body">
                <h6 class="card-title">Total des Dépenses</h6>
                <h3 class="fw-bold">{{ number_format($totalExpenses, 0, ',', ' ') }} FCFA</h3>
                <small>Transactions de type dépense</small>
            </div>
        </div>
    </div>
</div>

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