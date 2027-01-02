<?php

namespace App\Exports;

use App\Models\Donation;
use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReportExport implements FromArray, WithStyles
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function array(): array
    {
        $totalDonations = Donation::whereBetween('date', [$this->startDate, $this->endDate])->sum('amount');
        $totalOtherIncomes = Transaction::where('type', 'recette')
            ->whereBetween('date', [$this->startDate, $this->endDate])->sum('amount');
        $totalExpenses = Transaction::where('type', 'depense')
            ->whereBetween('date', [$this->startDate, $this->endDate])->sum('amount');
        $totalIncomes = $totalDonations + $totalOtherIncomes;

        $donationsCount = Donation::whereBetween('date', [$this->startDate, $this->endDate])->count();
        $anonymousCount = Donation::whereBetween('date', [$this->startDate, $this->endDate])
            ->where(function ($q) { $q->whereNull('donor_name')->orWhere('donor_name', ''); })->count();
        $namedCount = $donationsCount - $anonymousCount;

        $rows = [
            ['RAPPORT FINANCIER - Vision_Catholique'],
            ['Période', $this->startDate . ' au ' . $this->endDate],
            [],
            ['RÉSUMÉ'],
            ['Total des dons', $totalDonations],
            ['Autres recettes', $totalOtherIncomes],
            ['Total des entrées', $totalIncomes],
            ['Total des dépenses', $totalExpenses],
            ['Résultat de la période', $totalIncomes - $totalExpenses],
            [],
            ['DONS PAR TYPE'],
            ['Type', 'Nombre', 'Montant'],
        ];

        $donationsByType = Donation::whereBetween('date', [$this->startDate, $this->endDate])
            ->selectRaw('type, COUNT(*) as count, SUM(amount) as total')
            ->groupBy('type')->get();
        foreach ($donationsByType as $d) {
            $rows[] = [str_replace('_', ' ', $d->type), $d->count, $d->total];
        }

        $rows[] = [];
        $rows[] = ['DÉPENSES PAR CATÉGORIE'];
        $rows[] = ['Catégorie', 'Nombre', 'Montant'];

        $expensesByCategory = Transaction::where('type', 'depense')
            ->whereBetween('date', [$this->startDate, $this->endDate])
            ->selectRaw('category, COUNT(*) as count, SUM(amount) as total')
            ->groupBy('category')->get();
        foreach ($expensesByCategory as $e) {
            $rows[] = [$e->category, $e->count, $e->total];
        }

        $rows[] = [];
        $rows[] = ['RÉPARTITION DES DONS (anonyme)'];
        $rows[] = ['Dons nominatifs', $namedCount];
        $rows[] = ['Dons anonymes', $anonymousCount];

        return $rows;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 14]],
        ];
    }
}