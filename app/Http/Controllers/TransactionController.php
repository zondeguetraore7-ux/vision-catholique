<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index(Request $request)
{
    $query = Transaction::with('account')->orderBy('date', 'desc')->orderBy('id', 'desc');

    // Filtre par type (depense / recette)
    if ($request->filled('type')) {
        $query->where('type', $request->type);
    }

    // Recherche texte
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('description', 'like', "%$search%")
              ->orWhere('category', 'like', "%$search%");
        });
    }

    // Filtre par date (optionnel)
    if ($request->filled('date_from')) {
        $query->where('date', '>=', $request->date_from);
    }
    if ($request->filled('date_to')) {
        $query->where('date', '<=', $request->date_to);
    }

    $transactions = $query->paginate(15)->withQueryString();

    return view('transactions.index', compact('transactions'));
}

    public function create()
    {
        $accounts = Account::where('is_active', true)->get();
        return view('transactions.create', compact('accounts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'type' => 'required|in:recette,depense',
            'category' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'account_id' => 'required|exists:accounts,id',
        ]);

        $validated['created_by'] = Auth::id() ?? 1;

        Transaction::create($validated);

        // Mise à jour du solde du compte
        $account = Account::find($validated['account_id']);
        if ($validated['type'] === 'recette') {
            $account->current_balance += $validated['amount'];
        } else {
            $account->current_balance -= $validated['amount'];
        }
        $account->save();

        return redirect()->route('transactions.index')->with('success', 'Transaction enregistrée.');
    }

    public function edit(Transaction $transaction)
    {
        $accounts = Account::where('is_active', true)->get();
        return view('transactions.edit', compact('transaction', 'accounts'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'type' => 'required|in:recette,depense',
            'category' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'account_id' => 'required|exists:accounts,id',
        ]);

        // Annuler l'ancien impact
        $oldAccount = Account::find($transaction->account_id);
        if ($oldAccount) {
            if ($transaction->type === 'recette') {
                $oldAccount->current_balance -= $transaction->amount;
            } else {
                $oldAccount->current_balance += $transaction->amount;
            }
            $oldAccount->save();
        }

        $transaction->update($validated);

        // Appliquer le nouvel impact
        $newAccount = Account::find($validated['account_id']);
        if ($validated['type'] === 'recette') {
            $newAccount->current_balance += $validated['amount'];
        } else {
            $newAccount->current_balance -= $validated['amount'];
        }
        $newAccount->save();

        return redirect()->route('transactions.index')->with('success', 'Transaction modifiée.');
    }

    public function destroy(Transaction $transaction)
    {
        $account = Account::find($transaction->account_id);
        if ($account) {
            if ($transaction->type === 'recette') {
                $account->current_balance -= $transaction->amount;
            } else {
                $account->current_balance += $transaction->amount;
            }
            $account->save();
        }

        $transaction->delete();
        return redirect()->route('transactions.index')->with('success', 'Transaction supprimée.');
    }
    public function exportExcel()
{
    ob_clean();
    ob_end_flush();
    
    return \Maatwebsite\Excel\Facades\Excel::download(
        new \App\Exports\DonationsExport,
        'dons_' . date('Y-m-d') . '.xlsx'
    );
}
}