<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Account;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        // Total des dons
        $totalDonations = Donation::sum('amount');
        $totalDonationsCount = Donation::count();

        // Autres recettes (transactions de type recette)
        $totalOtherIncomes = Transaction::where('type', 'recette')->sum('amount');

        // Total Entrée = dons + autres recettes
        $totalIncomes = $totalDonations + $totalOtherIncomes;

        // Total dépenses
        $totalExpenses = Transaction::where('type', 'depense')->sum('amount');

        // Solde global des comptes
        $totalAccountsBalance = Account::sum('current_balance');

        // Répartition des dons par type
        $donationsByType = Donation::selectRaw('type, SUM(amount) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        // Derniers dons
        $recentDonations = Donation::with('account')
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalDonations',
            'totalDonationsCount',
            'totalOtherIncomes',
            'totalIncomes',
            'totalExpenses',
            'totalAccountsBalance',
            'donationsByType',
            'recentDonations'
        ));
    }
}