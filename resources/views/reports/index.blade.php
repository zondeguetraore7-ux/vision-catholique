@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h2>Rapports Financiers</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('reports.export.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-danger">📄 PDF</a>
        <a href="{{ route('reports.export.excel', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-success">📊 Excel</a>
    </div>
</div>

{{-- Filtres --}}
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
    <div class="mt-3 d-flex gap-2 flex-wrap">
        <a href="{{ route('reports.index', ['start_date' => now()->startOfMonth()->toDateString(), 'end_date' => now()->endOfMonth()->toDateString()]) }}" class="btn btn-sm btn-outline-secondary">Ce mois</a>
        <a href="{{ route('reports.index', ['start_date' => now()->subMonth()->startOfMonth()->toDateString(), 'end_date' => now()->subMonth()->endOfMonth()->toDateString()]) }}" class="btn btn-sm btn-outline-secondary">Mois dernier</a>
        <a href="{{ route('reports.index', ['start_date' => now()->startOfQuarter()->toDateString(), 'end_date' => now()->endOfQuarter()->toDateString()]) }}" class="btn btn-sm btn-outline-secondary">Ce trimestre</a>
        <a href="{{ route('reports.index', ['start_date' => now()->startOfYear()->toDateString(), 'end_date' => now()->endOfYear()->toDateString()]) }}" class="btn btn-sm btn-outline-secondary">Cette année</a>
    </div>
</div>

{{-- KPI --}}
<div class="row mb-4">
    <div class="col-md-4 col-lg-2 mb-3">
        <div class="card text-white bg-primary h-100"><div class="card-body text-center">
            <h6>Total des dons</h6>
            <h5 class="fw-bold">{{ number_format($totalDonations, 0, ',', ' ') }} F</h5>
            <small>{{ $donationsCount }} don(s)</small>
        </div></div>
    </div>
    <div class="col-md-4 col-lg-2 mb-3">
        <div class="card text-white bg-success h-100"><div class="card-body text-center">
            <h6>Autres recettes</h6>
            <h5 class="fw-bold">{{ number_format($totalOtherIncomes, 0, ',', ' ') }} F</h5>
        </div></div>
    </div>
    <div class="col-md-4 col-lg-2 mb-3">
        <div class="card text-white h-100" style="background-color:#e69138;"><div class="card-body text-center">
            <h6>Total entrées</h6>
            <h5 class="fw-bold">{{ number_format($totalIncomes, 0, ',', ' ') }} F</h5>
        </div></div>
    </div>
    <div class="col-md-4 col-lg-2 mb-3">
        <div class="card text-white bg-danger h-100"><div class="card-body text-center">
            <h6>Total dépenses</h6>
            <h5 class="fw-bold">{{ number_format($totalExpenses, 0, ',', ' ') }} F</h5>
        </div></div>
    </div>
    <div class="col-md-4 col-lg-2 mb-3">
        <div class="card text-white {{ $solde >= 0 ? 'bg-info' : 'bg-warning' }} h-100"><div class="card-body text-center">
            <h6>Solde période</h6>
            <h5 class="fw-bold">{{ number_format($solde, 0, ',', ' ') }} F</h5>
        </div></div>
    </div>
    <div class="col-md-4 col-lg-2 mb-3">
        <div class="card text-white bg-dark h-100"><div class="card-body text-center">
            <h6>Solde global</h6>
            <h5 class="fw-bold">{{ number_format($globalBalance, 0, ',', ' ') }} F</h5>
        </div></div>
    </div>
</div>

{{-- Comparaison avec période précédente --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white fw-bold">Comparaison avec la période précédente</div>
    <div class="card-body">
        <table class="table table-sm mb-0">
            <thead>
                <tr><th>Indicateur</th><th class="text-end">Période précédente</th><th class="text-end">Période actuelle</th><th class="text-end">Évolution</th></tr>
            </thead>
            <tbody>
                @php
                    $compare = [
                        ['Dons', $previous['totalDonations'], $totalDonations],
                        ['Autres recettes', $previous['totalOtherIncomes'], $totalOtherIncomes],
                        ['Total entrées', $previous['totalIncomes'], $totalIncomes],
                        ['Dépenses', $previous['totalExpenses'], $totalExpenses],
                        ['Solde', $previous['solde'], $solde],
                    ];
                @endphp
                @foreach($compare as [$label, $prev, $curr])
                <tr>
                    <td>{{ $label }}</td>
                    <td class="text-end">{{ number_format($prev, 0, ',', ' ') }} F</td>
                    <td class="text-end fw-bold">{{ number_format($curr, 0, ',', ' ') }} F</td>
                    <td class="text-end">
                        @if($prev > 0)
                            @php $pct = (($curr - $prev) / $prev) * 100; @endphp
                            <span class="{{ $pct >= 0 ? 'text-success' : 'text-danger' }}">
                                {{ $pct >= 0 ? '▲' : '▼' }} {{ number_format(abs($pct), 1) }}%
                            </span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Dons par type + Dépenses par catégorie --}}
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">Dons par type</div>
            <table class="table mb-0">
                <thead class="table-light"><tr><th>Type</th><th>Nombre</th><th class="text-end">Montant</th><th class="text-end">%</th></tr></thead>
                <tbody>
                @forelse($donationsByType as $type)
                    <tr>
                        <td>{{ str_replace('_', ' ', $type->type) }}</td>
                        <td>{{ $type->count }}</td>
                        <td class="text-end fw-bold">{{ number_format($type->total, 0, ',', ' ') }} F</td>
                        <td class="text-end text-muted">{{ $totalDonations > 0 ? number_format(($type->total / $totalDonations) * 100, 1) : 0 }}%</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-3">Aucun don</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">Dépenses par catégorie</div>
            <table class="table mb-0">
                <thead class="table-light"><tr><th>Catégorie</th><th>Nombre</th><th class="text-end">Montant</th><th class="text-end">%</th></tr></thead>
                <tbody>
                @forelse($expensesByCategory as $exp)
                    <tr>
                        <td>{{ $exp->category }}</td>
                        <td>{{ $exp->count }}</td>
                        <td class="text-end fw-bold">{{ number_format($exp->total, 0, ',', ' ') }} F</td>
                        <td class="text-end text-muted">{{ $totalExpenses > 0 ? number_format(($exp->total / $totalExpenses) * 100, 1) : 0 }}%</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-3">Aucune dépense</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Répartition anonyme des dons --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white fw-bold">Répartition des dons (statistique anonyme)</div>
    <div class="card-body">
        <div class="row text-center">
            <div class="col-md-6 mb-2">
                <h6 class="text-muted">Dons nominatifs</h6>
                <h4 class="fw-bold text-primary">{{ $namedDonations }}</h4>
            </div>
            <div class="col-md-6 mb-2">
                <h6 class="text-muted">Dons anonymes</h6>
                <h4 class="fw-bold text-secondary">{{ $anonymousDonations }}</h4>
            </div>
        </div>
    </div>
</div>

{{-- Évolution mensuelle --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white fw-bold">Évolution mensuelle {{ $year }}</div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead class="table-light">
                <tr>
                    <th>Mois</th>
                    <th class="text-end">Dons</th>
                    <th class="text-end">Autres recettes</th>
                    <th class="text-end">Entrées</th>
                    <th class="text-end">Dépenses</th>
                    <th class="text-end">Solde</th>
                </tr>
            </thead>
            <tbody>
            @foreach($monthly as $m)
                <tr>
                    <td class="text-capitalize">{{ $m['month'] }}</td>
                    <td class="text-end">{{ number_format($m['donations'], 0, ',', ' ') }} F</td>
                    <td class="text-end">{{ number_format($m['other_incomes'], 0, ',', ' ') }} F</td>
                    <td class="text-end">{{ number_format($m['incomes'], 0, ',', ' ') }} F</td>
                    <td class="text-end">{{ number_format($m['expenses'], 0, ',', ' ') }} F</td>
                    <td class="text-end fw-bold {{ $m['solde'] >= 0 ? 'text-success' : 'text-danger' }}">{{ number_format($m['solde'], 0, ',', ' ') }} F</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Solde de l'année précédente --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white fw-bold">Solde de l'année précédente ({{ $previousYear }})</div>
    <div class="card-body">
        <div class="row text-center">
            <div class="col-md-3 mb-2">
                <h6 class="text-muted">Dons {{ $previousYear }}</h6>
                <h5 class="fw-bold text-primary">{{ number_format($previousYearData['donations'], 0, ',', ' ') }} F</h5>
            </div>
            <div class="col-md-3 mb-2">
                <h6 class="text-muted">Autres recettes {{ $previousYear }}</h6>
                <h5 class="fw-bold text-success">{{ number_format($previousYearData['other_incomes'], 0, ',', ' ') }} F</h5>
            </div>
            <div class="col-md-3 mb-2">
                <h6 class="text-muted">Dépenses {{ $previousYear }}</h6>
                <h5 class="fw-bold text-danger">{{ number_format($previousYearData['expenses'], 0, ',', ' ') }} F</h5>
            </div>
            <div class="col-md-3 mb-2">
                <h6 class="text-muted">Solde {{ $previousYear }}</h6>
                <h5 class="fw-bold {{ $previousYearData['solde'] >= 0 ? 'text-info' : 'text-warning' }}">{{ number_format($previousYearData['solde'], 0, ',', ' ') }} F</h5>
            </div>
        </div>
    </div>
</div>
@endsection