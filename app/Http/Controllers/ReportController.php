<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Exports\ReportExport;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        $data = $this->getReportData($startDate, $endDate);

        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        $days = $start->diffInDays($end) + 1;
        $prevEnd = $start->copy()->subDay();
        $prevStart = $prevEnd->copy()->subDays($days - 1);
        $previous = $this->getReportData($prevStart->toDateString(), $prevEnd->toDateString());

        $year = $start->year;
        $monthly = $this->getMonthlyEvolution($year);

        // Solde de l'année précédente
        $previousYear = $year - 1;
        $previousYearData = $this->getYearTotals($previousYear);

        return view('reports.index', array_merge($data, [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'previous' => $previous,
            'monthly' => $monthly,
            'year' => $year,
            'previousYear' => $previousYear,
            'previousYearData' => $previousYearData,
        ]));
    }

    public function exportPdf(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        $data = $this->getReportData($startDate, $endDate);
        $data['startDate'] = $startDate;
        $data['endDate'] = $endDate;

        $year = Carbon::parse($startDate)->year;
        $data['previousYear'] = $year - 1;
        $data['previousYearData'] = $this->getYearTotals($year - 1);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf', $data);
        return $pdf->download('rapport_financier_' . $startDate . '_au_' . $endDate . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        return \Maatwebsite\Excel\Facades\Excel::download(
            new ReportExport($startDate, $endDate),
            'rapport_financier_' . $startDate . '_au_' . $endDate . '.xlsx'
        );
    }

    private function getReportData($startDate, $endDate)
    {
        $totalDonations = Donation::whereBetween('date', [$startDate, $endDate])->sum('amount');
        $donationsCount = Donation::whereBetween('date', [$startDate, $endDate])->count();

        $totalOtherIncomes = Transaction::where('type', 'recette')
            ->whereBetween('date', [$startDate, $endDate])->sum('amount');

        $totalExpenses = Transaction::where('type', 'depense')
            ->whereBetween('date', [$startDate, $endDate])->sum('amount');

        $totalIncomes = $totalDonations + $totalOtherIncomes;
        $solde = $totalIncomes - $totalExpenses;

        $donationsByType = Donation::whereBetween('date', [$startDate, $endDate])
            ->selectRaw('type, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('type')
            ->orderByDesc('total')
            ->get();

        $expensesByCategory = Transaction::where('type', 'depense')
            ->whereBetween('date', [$startDate, $endDate])
            ->selectRaw('category, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        $donationsByAccount = Donation::with('account')
            ->whereBetween('date', [$startDate, $endDate])
            ->selectRaw('account_id, SUM(amount) as total')
            ->groupBy('account_id')
            ->get();

        $anonymousDonations = Donation::whereBetween('date', [$startDate, $endDate])
            ->where(function ($q) {
                $q->whereNull('donor_name')->orWhere('donor_name', '');
            })->count();

        $namedDonations = $donationsCount - $anonymousDonations;

        $globalBalance = Account::sum('current_balance');

        return compact(
            'totalDonations', 'donationsCount',
            'totalExpenses', 'totalOtherIncomes', 'totalIncomes', 'solde',
            'donationsByType', 'expensesByCategory',
            'donationsByAccount',
            'anonymousDonations', 'namedDonations',
            'globalBalance'
        );
    }

    private function getMonthlyEvolution($year)
    {
        $months = [];
        for ($m = 1; $m <= 12; $m++) {
            $start = Carbon::create($year, $m, 1)->startOfMonth();
            $end = $start->copy()->endOfMonth();

            $donations = Donation::whereBetween('date', [$start->toDateString(), $end->toDateString()])->sum('amount');
            $otherIncomes = Transaction::where('type', 'recette')
                ->whereBetween('date', [$start->toDateString(), $end->toDateString()])->sum('amount');
            $expenses = Transaction::where('type', 'depense')
                ->whereBetween('date', [$start->toDateString(), $end->toDateString()])->sum('amount');
            $incomes = $donations + $otherIncomes;

            $months[] = [
                'month' => $start->translatedFormat('M Y'),
                'donations' => $donations,
                'other_incomes' => $otherIncomes,
                'incomes' => $incomes,
                'expenses' => $expenses,
                'solde' => $incomes - $expenses,
            ];
        }
        return $months;
    }

    private function getYearTotals($year)
    {
        $start = Carbon::create($year, 1, 1)->startOfYear()->toDateString();
        $end = Carbon::create($year, 12, 31)->endOfYear()->toDateString();

        $donations = Donation::whereBetween('date', [$start, $end])->sum('amount');
        $otherIncomes = Transaction::where('type', 'recette')
            ->whereBetween('date', [$start, $end])->sum('amount');
        $expenses = Transaction::where('type', 'depense')
            ->whereBetween('date', [$start, $end])->sum('amount');
        $incomes = $donations + $otherIncomes;

        return [
            'donations' => $donations,
            'other_incomes' => $otherIncomes,
            'incomes' => $incomes,
            'expenses' => $expenses,
            'solde' => $incomes - $expenses,
        ];
    }
}