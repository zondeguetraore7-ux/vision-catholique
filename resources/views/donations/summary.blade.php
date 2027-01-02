@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Dons & Offrandes — Résumé</h2>
    <div class="dropdown">
        <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
            Dons & Offrandes
        </button>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{ route('donations.index') }}">Nouveau don</a></li>
            <li><a class="dropdown-item active" href="{{ route('donations.summary') }}">Résumer</a></li>
        </ul>
    </div>
</div>

<div class="row">
    <div class="col-md-5 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">Répartition des Dons par Type</div>
            <ul class="list-group list-group-flush">
                @forelse($donationsByType as $type)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="text-capitalize">{{ str_replace('_', ' ', $type->type) }}</span>
                        <span class="badge bg-primary rounded-pill">{{ number_format($type->total, 0, ',', ' ') }} FCFA</span>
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