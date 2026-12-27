<?php

namespace App\Exports;

use App\Models\Donation;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DonationsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Donation::with('account')->orderBy('date', 'desc')->get();
    }

    public function headings(): array
    {
        return ['Date', 'Type', 'Montant (FCFA)', 'Donateur', 'Téléphone', 'Intention', 'Compte', 'Notes'];
    }

    public function map($donation): array
    {
        return [
            $donation->date,
            $donation->type,
            $donation->amount,
            $donation->donor_name ?? 'Anonyme',
            $donation->donor_phone ?? '',
            $donation->mass_intention ?? '',
            $donation->account->name ?? '',
            $donation->notes ?? '',
        ];
    }
}