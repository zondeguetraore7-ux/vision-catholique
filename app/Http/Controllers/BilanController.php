<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Donation;
use App\Models\Transaction;
use App\Models\Invoice;
use Carbon\Carbon;

class BilanController extends Controller
{
    public function index()
    {
        $data = $this->getBilanData();
        return view('bilan.index', $data);
    }

    public function exportPdf()
    {
        $data = $this->getBilanData();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('bilan.pdf', $data);
        return $pdf->download('bilan_' . $data['currentYear'] . '_' . date('Y-m-d') . '.pdf');
    }

    private function getBilanData()
    {
        $currentYear = Carbon::now()->year;

        // ---- ACTIF : Trésorerie par type de compte ----
        $treasuryByType = Account::where('is_active', true)
            ->selectRaw('type, SUM(current_balance) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        $totalTreasury = Account::where('is_active', true)->sum('current_balance');

        // Immobilisations (non encore modélisées)
        $totalFixedAssets = 0;

        // Créances (non encore modélisées)
        $totalReceivables = 0;

        // TOTAL ACTIF
        $totalAssets = $totalTreasury + $totalFixedAssets + $totalReceivables;

        // ---- PASSIF : Dettes (factures non payées) ----
        $unpaidInvoices = Invoice::where('status', '!=', 'paid')
            ->with('supplier')
            ->orderBy('due_date')
            ->get();
        $totalDebts = Invoice::where('status', '!=', 'paid')->sum('amount');

        // ---- Fonds propres = Actif - Dettes (équilibre) ----
        $fondsPropres = $totalAssets - $totalDebts;

        // ---- Détail du solde de l'exercice en cours ----
        $start = Carbon::create($currentYear, 1, 1)->startOfYear()->toDateString();
        $end = Carbon::create($currentYear, 12, 31)->endOfYear()->toDateString();

        $yearDonations = Donation::whereBetween('date', [$start, $end])->sum('amount');
        $yearOtherIncomes = Transaction::where('type', 'recette')
            ->whereBetween('date', [$start, $end])->sum('amount');
        $yearExpenses = Transaction::where('type', 'depense')
            ->whereBetween('date', [$start, $end])->sum('amount');
        $yearIncomes = $yearDonations + $yearOtherIncomes;
        $soldeExercice = $yearIncomes - $yearExpenses;

        // ---- Report à nouveau (exercices antérieurs) ----
        $reportANouveau = $fondsPropres - $soldeExercice;

        return compact(
            'currentYear',
            'treasuryByType', 'totalTreasury', 'totalFixedAssets', 'totalReceivables', 'totalAssets',
            'unpaidInvoices', 'totalDebts',
            'fondsPropres', 'reportANouveau', 'soldeExercice',
            'yearDonations', 'yearOtherIncomes', 'yearIncomes', 'yearExpenses'
        );
    }
}