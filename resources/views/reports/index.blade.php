@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Rapports Financiers</h2>
</div>

<div class="card shadow-sm p-4 mb-4">
    <form action="{{ route('reports.index') }}" method="GET" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label">Date de début</label>
            <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Date de fin</label>
            <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary w-100">Filtrer</button>
        </div>
    </form>
</div>

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white shadow-sm h-100">
            <div class="card-body">
                <h6>Total des dons</h6>
                <h4 class="fw-bold">{{ number_format($totalDonations, 0, ',', ' ') }} FCFA</h4>
                <small>{{ $donationsCount }} don(s)</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white shadow-sm h-100">
            <div class="card-body">
                <h6>Autres recettes</h6>
                <h4 class="fw-bold">{{ number_format($totalOtherIncomes, 0, ',', ' ') }} FCFA</h4>
                <small>Transactions de type recette</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-danger text-white shadow-sm h-100">
            <div class="card-body">
                <h6>Total des dépenses</h6>
                <h4 class="fw-bold">{{ number_format($totalExpenses, 0, ',', ' ') }} FCFA</h4>
                <small>Transactions de type dépense</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-dark text-white shadow-sm h-100">
            <div class="card-body">
                <h6>Solde global actuel</h6>
                <h4 class="fw-bold">{{ number_format($globalBalance, 0, ',', ' ') }} FCFA</h4>
                <small>Tous comptes confondus</small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">Dons par type</div>
            <table class="table mb-0">
                <thead class="table-light">
                    <tr><th>Type</th><th>Nombre</th><th class="text-end">Montant</th></tr>
                </thead>
                <tbody>
                    @forelse($donationsByType as $type)
                    <tr>
                        <td>{{ str_replace('_', ' ', $type->type) }}</td>
                        <td>{{ $type->count }}</td>
                        <td class="text-end fw-bold">{{ number_format($type->total, 0, ',', ' ') }} FCFA</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="text-center text-muted py-3">Aucun don</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">Dons par compte</div>
            <table class="table mb-0">
                <thead class="table-light">
                    <tr><th>Compte</th><th class="text-end">Montant</th></tr>
                </thead>
                <tbody>
                    @forelse($donationsByAccount as $row)
                    <tr>
                        <td>{{ $row->account->name ?? '-' }}</td>
                        <td class="text-end fw-bold">{{ number_format($row->total, 0, ',', ' ') }} FCFA</td>
                    </tr>
                    @empty
                    <tr><td colspan="2" class="text-center text-muted py-3">Aucun don</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('reports.export.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-danger" target="_blank">
        📄 Exporter en PDF
    </a>
</div>
@endsection