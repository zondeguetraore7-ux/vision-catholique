<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        // Total des dons sur la période
        $totalDonations = Donation::whereBetween('date', [$startDate, $endDate])->sum('amount');
        $donationsCount = Donation::whereBetween('date', [$startDate, $endDate])->count();

        // Total des dépenses sur la période
        $totalExpenses = Transaction::where('type', 'depense')
            ->whereBetween('date', [$startDate, $endDate])
            ->sum('amount');

        // Total des recettes autres que dons (transaction recette)
        $totalOtherIncomes = Transaction::where('type', 'recette')
            ->whereBetween('date', [$startDate, $endDate])
            ->sum('amount');

        // Répartition des dons par type sur la période
        $donationsByType = Donation::whereBetween('date', [$startDate, $endDate])
            ->selectRaw('type, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('type')
            ->get();

        // Répartition par compte
        $donationsByAccount = Donation::with('account')
            ->whereBetween('date', [$startDate, $endDate])
            ->selectRaw('account_id, SUM(amount) as total')
            ->groupBy('account_id')
            ->get();

        // Solde global actuel
        $globalBalance = Account::sum('current_balance');

        return view('reports.index', compact(
            'startDate', 'endDate',
            'totalDonations', 'donationsCount',
            'totalExpenses', 'totalOtherIncomes',
            'donationsByType', 'donationsByAccount',
            'globalBalance'
        ));
    }

    public function exportPdf(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        $data = $this->getReportData($startDate, $endDate);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf', $data);
        return $pdf->download('rapport_financier_' . $startDate . '_au_' . $endDate . '.pdf');
    }

    private function getReportData($startDate, $endDate)
    {
        $totalDonations = Donation::whereBetween('date', [$startDate, $endDate])->sum('amount');
        $donationsCount = Donation::whereBetween('date', [$startDate, $endDate])->count();
        $totalExpenses = Transaction::where('type', 'depense')
            ->whereBetween('date', [$startDate, $endDate])->sum('amount');
        $totalOtherIncomes = Transaction::where('type', 'recette')
            ->whereBetween('date', [$startDate, $endDate])->sum('amount');
        $donationsByType = Donation::whereBetween('date', [$startDate, $endDate])
            ->selectRaw('type, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('type')->get();
        $donationsByAccount = Donation::with('account')
            ->whereBetween('date', [$startDate, $endDate])
            ->selectRaw('account_id, SUM(amount) as total')
            ->groupBy('account_id')->get();
        $globalBalance = Account::sum('current_balance');

        return compact(
            'startDate', 'endDate',
            'totalDonations', 'donationsCount',
            'totalExpenses', 'totalOtherIncomes',
            'donationsByType', 'donationsByAccount',
            'globalBalance'
        );
    }
}