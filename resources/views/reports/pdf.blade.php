<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport Financier</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { color: #1e3a8a; font-size: 18px; margin: 0; }
        .header h2 { font-size: 13px; font-weight: normal; color: #555; margin: 5px 0; }
        h3 { background: #1e3a8a; color: #fff; padding: 6px 10px; font-size: 12px; margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th, td { border: 1px solid #ccc; padding: 5px 7px; text-align: left; }
        th { background: #f0f4f8; }
        .text-end { text-align: right; }
        .summary td { font-weight: bold; }
        .positive { color: green; }
        .negative { color: red; }
    </style>
</head>
<body>

<div class="header">
    <h1>Vision_Catholique</h1>
    <h2>Rapport Financier</h2>
    <h2>Période : du {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</h2>
</div>

<h3>Résumé</h3>
<table class="summary">
    <tr><td>Total des dons</td><td class="text-end">{{ number_format($totalDonations, 0, ',', ' ') }} F ({{ $donationsCount }} dons)</td></tr>
    <tr><td>Autres recettes</td><td class="text-end">{{ number_format($totalOtherIncomes, 0, ',', ' ') }} F</td></tr>
    <tr><td>Total des entrées</td><td class="text-end">{{ number_format($totalIncomes, 0, ',', ' ') }} F</td></tr>
    <tr><td>Total des dépenses</td><td class="text-end">{{ number_format($totalExpenses, 0, ',', ' ') }} F</td></tr>
    <tr><td>Solde de la période</td><td class="text-end {{ $solde >= 0 ? 'positive' : 'negative' }}">{{ number_format($solde, 0, ',', ' ') }} F</td></tr>
    <tr><td>Solde global actuel</td><td class="text-end">{{ number_format($globalBalance, 0, ',', ' ') }} F</td></tr>
</table>

<h3>Dons par type</h3>
<table>
    <thead><tr><th>Type</th><th>Nombre</th><th class="text-end">Montant</th><th class="text-end">%</th></tr></thead>
    <tbody>
    @forelse($donationsByType as $type)
        <tr>
            <td>{{ str_replace('_', ' ', $type->type) }}</td>
            <td>{{ $type->count }}</td>
            <td class="text-end">{{ number_format($type->total, 0, ',', ' ') }} F</td>
            <td class="text-end">{{ $totalDonations > 0 ? number_format(($type->total / $totalDonations) * 100, 1) : 0 }}%</td>
        </tr>
    @empty
        <tr><td colspan="4">Aucun don</td></tr>
    @endforelse
    </tbody>
</table>

<h3>Dépenses par catégorie</h3>
<table>
    <thead><tr><th>Catégorie</th><th>Nombre</th><th class="text-end">Montant</th><th class="text-end">%</th></tr></thead>
    <tbody>
    @forelse($expensesByCategory as $exp)
        <tr>
            <td>{{ $exp->category }}</td>
            <td>{{ $exp->count }}</td>
            <td class="text-end">{{ number_format($exp->total, 0, ',', ' ') }} F</td>
            <td class="text-end">{{ $totalExpenses > 0 ? number_format(($exp->total / $totalExpenses) * 100, 1) : 0 }}%</td>
        </tr>
    @empty
        <tr><td colspan="4">Aucune dépense</td></tr>
    @endforelse
    </tbody>
</table>

<h3>Répartition des dons (statistique anonyme)</h3>
<table>
    <tr><td>Dons nominatifs</td><td class="text-end">{{ $namedDonations }}</td></tr>
    <tr><td>Dons anonymes</td><td class="text-end">{{ $anonymousDonations }}</td></tr>
</table>

@if(isset($previousYearData))
<h3>Solde de l'année précédente ({{ $previousYear }})</h3>
<table>
    <tr><td>Dons {{ $previousYear }}</td><td class="text-end">{{ number_format($previousYearData['donations'], 0, ',', ' ') }} F</td></tr>
    <tr><td>Autres recettes {{ $previousYear }}</td><td class="text-end">{{ number_format($previousYearData['other_incomes'], 0, ',', ' ') }} F</td></tr>
    <tr><td>Dépenses {{ $previousYear }}</td><td class="text-end">{{ number_format($previousYearData['expenses'], 0, ',', ' ') }} F</td></tr>
    <tr><td><strong>Solde {{ $previousYear }}</strong></td><td class="text-end {{ $previousYearData['solde'] >= 0 ? 'positive' : 'negative' }}"><strong>{{ number_format($previousYearData['solde'], 0, ',', ' ') }} F</strong></td></tr>
</table>
@endif

<p style="text-align: right; margin-top: 20px; font-style: italic; color: #777; font-size: 10px;">
    Généré par Vision_Catholique le {{ now()->format('d/m/Y à H:i') }}
</p>
</body>
</html>