<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Reçu de Don - Vision_Catholique</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 13px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { font-size: 20px; margin: 0; color: #1e3a8a; }
        .header h2 { font-size: 14px; margin: 5px 0; font-weight: normal; color: #555; }
        .receipt-box { border: 1px solid #ccc; padding: 20px; border-radius: 5px; }
        .receipt-title { text-align: center; font-size: 16px; font-weight: bold; margin-bottom: 15px; text-decoration: underline; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table th, table td { padding: 8px; text-align: left; border-bottom: 1px solid #eee; }
        table th { width: 40%; font-weight: bold; color: #555; }
        .amount { font-size: 16px; font-weight: bold; color: #1e3a8a; }
        .footer { margin-top: 30px; text-align: right; font-style: italic; }
        .signature { margin-top: 50px; width: 100%; }
        .signature td { border: none; text-align: center; }
        .signature-line { border-top: 1px solid #000; width: 200px; margin: 0 auto; padding-top: 5px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Vision_Catholique</h1>
        <h2>Paroisse / Diocèse</h2>
        <h2>Gestion de la Trésorerie</h2>
    </div>

    <div class="receipt-box">
        <div class="receipt-title">REÇU DE DON</div>

        <p><strong>N° de reçu :</strong> REC-{{ str_pad($donation->id, 6, '0', STR_PAD_LEFT) }}</p>
        <p><strong>Date :</strong> {{ \Carbon\Carbon::parse($donation->date)->format('d/m/Y') }}</p>

        <table>
            <tr>
                <th>Donateur :</th>
                <td>{{ $donation->donor_name ?? 'Anonyme' }}</td>
            </tr>
            @if($donation->donor_phone)
            <tr>
                <th>Téléphone :</th>
                <td>{{ $donation->donor_phone }}</td>
            </tr>
            @endif
            <tr>
                <th>Type de don :</th>
                <td>{{ str_replace('_', ' ', ucfirst($donation->type)) }}</td>
            </tr>
            @if($donation->mass_intention)
            <tr>
                <th>Intention de messe :</th>
                <td>{{ $donation->mass_intention }}</td>
            </tr>
            @endif
            <tr>
                <th>Compte de destination :</th>
                <td>{{ $donation->account->name ?? '-' }}</td>
            </tr>
            <tr>
                <th>Montant :</th>
                <td class="amount">{{ number_format($donation->amount, 0, ',', ' ') }} FCFA</td>
            </tr>
            @if($donation->notes)
            <tr>
                <th>Notes :</th>
                <td>{{ $donation->notes }}</td>
            </tr>
            @endif
        </table>

        <p style="font-size: 11px; color: #777;">
            Ce reçu atteste de la réception du don mentionné ci-dessus pour les besoins de la paroisse.
            Merci pour votre générosité.
        </p>

        <table class="signature">
            <tr>
                <td>
                    <div class="signature-line">Le Donateur</div>
                </td>
                <td>
                    <div class="signature-line">Le Curé / Économe</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Généré par Vision_Catholique le {{ now()->format('d/m/Y à H:i') }}
    </div>

</body>
</html>