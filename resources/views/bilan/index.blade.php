@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h2>Bilan — Actif & Passif</h2>
    <a href="{{ route('bilan.export.pdf') }}" class="btn btn-danger">📄 Exporter PDF</a>
</div>

<div class="alert alert-info mb-4">
    <strong>Bilan arrêté au {{ now()->format('d/m/Y à H:i') }}</strong> — Exercice en cours : <strong>{{ $currentYear }}</strong>
</div>

<div class="row">
    {{-- ACTIF --}}
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-primary text-white fw-bold">ACTIF</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr><th>Poste</th><th class="text-end">Montant</th></tr>
                    </thead>
                    <tbody>
                        <tr><td colspan="2" class="fw-bold bg-light">Trésorerie</td></tr>
                        @foreach(['caisse' => 'Caisse (espèces)', 'banque' => 'Banque', 'epargne' => 'Épargne', 'placement' => 'Placement'] as $key => $label)
                        <tr>
                            <td class="ps-4">{{ $label }}</td>
                            <td class="text-end">{{ number_format($treasuryByType[$key] ?? 0, 0, ',', ' ') }} F</td>
                        </tr>
                        @endforeach
                        <tr class="table-light fw-bold">
                            <td>Total trésorerie</td>
                            <td class="text-end">{{ number_format($totalTreasury, 0, ',', ' ') }} F</td>
                        </tr>

                        <tr><td colspan="2" class="fw-bold bg-light">Immobilisations</td></tr>
                        <tr>
                            <td class="ps-4">Bâtiments, terrains, équipements</td>
                            <td class="text-end text-muted">{{ number_format($totalFixedAssets, 0, ',', ' ') }} F</td>
                        </tr>

                        <tr><td colspan="2" class="fw-bold bg-light">Créances</td></tr>
                        <tr>
                            <td class="ps-4">Dons promis, remboursements à recevoir</td>
                            <td class="text-end text-muted">{{ number_format($totalReceivables, 0, ',', ' ') }} F</td>
                        </tr>
                    </tbody>
                    <tfoot class="table-primary">
                        <tr>
                            <th>TOTAL ACTIF</th>
                            <th class="text-end">{{ number_format($totalAssets, 0, ',', ' ') }} F</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    {{-- PASSIF --}}
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-danger text-white fw-bold">PASSIF</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr><th>Poste</th><th class="text-end">Montant</th></tr>
                    </thead>
                    <tbody>
                        <tr><td colspan="2" class="fw-bold bg-light">Dettes</td></tr>
                        <tr>
                            <td class="ps-4">Factures fournisseurs impayées</td>
                            <td class="text-end">{{ number_format($totalDebts, 0, ',', ' ') }} F</td>
                        </tr>
                        <tr class="table-light fw-bold">
                            <td>Total dettes</td>
                            <td class="text-end">{{ number_format($totalDebts, 0, ',', ' ') }} F</td>
                        </tr>

                        <tr><td colspan="2" class="fw-bold bg-light">Fonds propres</td></tr>
                        <tr>
                            <td class="ps-4">Report à nouveau (exercices antérieurs)</td>
                            <td class="text-end">{{ number_format($reportANouveau, 0, ',', ' ') }} F</td>
                        </tr>
                        <tr>
                            <td class="ps-4">Solde de l'exercice {{ $currentYear }}</td>
                            <td class="text-end {{ $soldeExercice >= 0 ? 'text-success' : 'text-danger' }}">
                                {{ number_format($soldeExercice, 0, ',', ' ') }} F
                            </td>
                        </tr>
                        <tr class="table-light fw-bold">
                            <td>Total fonds propres</td>
                            <td class="text-end">{{ number_format($fondsPropres, 0, ',', ' ') }} F</td>
                        </tr>
                    </tbody>
                    <tfoot class="table-danger">
                        <tr>
                            <th>TOTAL PASSIF</th>
                            <th class="text-end">{{ number_format($totalDebts + $fondsPropres, 0, ',', ' ') }} F</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Contrôle d'équilibre --}}
@php $difference = $totalAssets - ($totalDebts + $fondsPropres); @endphp
@if(abs($difference) < 1)
    <div class="alert alert-success">
        ✅ <strong>Bilan équilibré</strong> — Total Actif = Total Passif = {{ number_format($totalAssets, 0, ',', ' ') }} F
    </div>
@else
    <div class="alert alert-warning">
        ⚠️ <strong>Écart détecté</strong> : {{ number_format($difference, 0, ',', ' ') }} F entre Actif et Passif
    </div>
@endif

{{-- Détail des dettes --}}
@if($unpaidInvoices->count() > 0)
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white fw-bold">Détail des dettes ({{ $unpaidInvoices->count() }} facture(s) impayée(s))</div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead class="table-light">
                <tr>
                    <th>N° Facture</th>
                    <th>Fournisseur</th>
                    <th>Date</th>
                    <th>Échéance</th>
                    <th class="text-end">Montant</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach($unpaidInvoices as $inv)
                <tr>
                    <td class="fw-bold">{{ $inv->invoice_number }}</td>
                    <td>{{ $inv->supplier->name ?? '-' }}</td>
                    <td>{{ $inv->invoice_date }}</td>
                    <td>
                        {{ $inv->due_date ?? '-' }}
                        @if($inv->due_date && \Carbon\Carbon::parse($inv->due_date)->isPast())
                            <span class="badge bg-danger">En retard</span>
                        @endif
                    </td>
                    <td class="text-end fw-bold">{{ number_format($inv->amount, 0, ',', ' ') }} F</td>
                    <td>
                        @if($inv->status === 'partial')
                            <span class="badge bg-warning text-dark">Partielle</span>
                        @else
                            <span class="badge bg-danger">Non payée</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- Détail du solde de l'exercice --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white fw-bold">Détail du solde de l'exercice {{ $currentYear }}</div>
    <div class="card-body">
        <table class="table mb-0">
            <tbody>
                <tr><td>Dons {{ $currentYear }}</td><td class="text-end">{{ number_format($yearDonations, 0, ',', ' ') }} F</td></tr>
                <tr><td>Autres recettes {{ $currentYear }}</td><td class="text-end">{{ number_format($yearOtherIncomes, 0, ',', ' ') }} F</td></tr>
                <tr class="fw-bold"><td>Total entrées {{ $currentYear }}</td><td class="text-end">{{ number_format($yearIncomes, 0, ',', ' ') }} F</td></tr>
                <tr><td>Total dépenses {{ $currentYear }}</td><td class="text-end text-danger">- {{ number_format($yearExpenses, 0, ',', ' ') }} F</td></tr>
                <tr class="fw-bold table-light">
                    <td>Solde de l'exercice {{ $currentYear }}</td>
                    <td class="text-end {{ $soldeExercice >= 0 ? 'text-success' : 'text-danger' }}">
                        {{ number_format($soldeExercice, 0, ',', ' ') }} F
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

{{-- Note explicative --}}
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <small class="text-muted">
            <strong>Note :</strong> Le bilan présente la situation actuelle des comptes au moment de la consultation.
            Les <strong>immobilisations</strong> (bâtiments, terrains, équipements) et les <strong>créances</strong> (dons promis) ne sont pas encore suivies par le logiciel et apparaissent donc à 0 F.
            Les <strong>fonds propres</strong> sont calculés automatiquement comme la différence entre l'Actif et les Dettes, garantissant l'équilibre du bilan.
        </small>
    </div>
</div>
@endsection