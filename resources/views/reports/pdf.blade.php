<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport Financier</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { color: #1e3a8a; font-size: 20px; margin: 0; }
        .header h2 { font-size: 14px; font-weight: normal; color: #555; margin: 5px 0; }
        h3 { background: #1e3a8a; color: #fff; padding: 6px 10px; font-size: 14px; margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background: #f0f4f8; }
        .text-end { text-align: right; }
        .summary td { font-weight: bold; }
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
    <tr><td>Total des dons</td><td class="text-end">{{ number_format($totalDonations, 0, ',', ' ') }} FCFA ({{ $donationsCount }} dons)</td></tr>
    <tr><td>Autres recettes</td><td class="text-end">{{ number_format($totalOtherIncomes, 0, ',', ' ') }} FCFA</td></tr>
    <tr><td>Total des dépenses</td><td class="text-end">{{ number_format($totalExpenses, 0, ',', ' ') }} FCFA</td></tr>
    <tr><td>Solde global actuel</td><td class="text-end">{{ number_format($globalBalance, 0, ',', ' ') }} FCFA</td></tr>
</table>

<h3>Dons par type</h3>
<table>
    <thead>
        <tr><th>Type</th><th>Nombre</th><th class="text-end">Montant</th></tr>
    </thead>
    <tbody>
        @forelse($donationsByType as $type)
        <tr>
            <td>{{ str_replace('_', ' ', $type->type) }}</td>
            <td>{{ $type->count }}</td>
            <td class="text-end">{{ number_format($type->total, 0, ',', ' ') }} FCFA</td>
        </tr>
        @empty
        <tr><td colspan="3">Aucun don</td></tr>
        @endforelse
    </tbody>
</table>

<h3>Dons par compte</h3>
<table>
    <thead>
        <tr><th>Compte</th><th class="text-end">Montant</th></tr>
    </thead>
    <tbody>
        @forelse($donationsByAccount as $row)
        <tr>
            <td>{{ $row->account->name ?? '-' }}</td>
            <td class="text-end">{{ number_format($row->total, 0, ',', ' ') }} FCFA</td>
        </tr>
        @empty
        <tr><td colspan="2">Aucun don</td></tr>
        @endforelse
    </tbody>
</table>

<p style="text-align: right; margin-top: 30px; font-style: italic; color: #777;">
    Généré par Vision_Catholique le {{ now()->format('d/m/Y à H:i') }}
</p>
</body>
</html>