<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TransactionsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Transaction::with('account')->orderBy('date', 'desc')->get();
    }

    public function headings(): array
    {
        return ['Date', 'Type', 'Catégorie', 'Description', 'Montant (FCFA)', 'Compte'];
    }

    public function map($transaction): array
    {
        return [
            $transaction->date,
            $transaction->type,
            $transaction->category,
            $transaction->description,
            $transaction->amount,
            $transaction->account->name ?? '',
        ];
    }
}