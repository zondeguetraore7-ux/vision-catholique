<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Account;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        $totalDonations = Donation::sum('amount');
        $totalAccountsBalance = Account::sum('current_balance');
        $totalDonationsCount = Donation::count();

        // Total des dépenses (transactions de type depense)
        $totalExpenses = Transaction::where('type', 'depense')->sum('amount');

        // Résumé par type de don
        $donationsByType = Donation::selectRaw('type, SUM(amount) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        // Dernières 5 opérations (dons)
        $recentDonations = Donation::with('account')
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        // Dernières 5 transactions
        $recentTransactions = Transaction::with('account')
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalDonations',
            'totalAccountsBalance',
            'totalDonationsCount',
            'totalExpenses',
            'donationsByType',
            'recentDonations',
            'recentTransactions'
        ));
    }
}