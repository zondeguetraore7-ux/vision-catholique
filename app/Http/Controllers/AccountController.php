<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index()
    {
        $accounts = Account::all();
        return view('accounts.index', compact('accounts'));
    }

    public function create()
    {
        return view('accounts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:caisse,banque,epargne,placement',
            'account_number' => 'nullable|string|max:100',
            'initial_balance' => 'required|numeric|min:0',
        ]);

        $validated['current_balance'] = $validated['initial_balance'];
        $validated['is_active'] = true;

        Account::create($validated);

        return redirect()->route('accounts.index')->with('success', 'Compte créé avec succès.');
    }

    public function edit(Account $account)
    {
        return view('accounts.edit', compact('account'));
    }

    public function update(Request $request, Account $account)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:caisse,banque,epargne,placement',
            'account_number' => 'nullable|string|max:100',
            'is_active' => 'boolean',
        ]);

        $account->update($validated);

        return redirect()->route('accounts.index')->with('success', 'Compte modifié avec succès.');
    }

    public function destroy(Account $account)
    {
        if ($account->donations()->count() > 0 || $account->transactions()->count() > 0) {
            return back()->withErrors(['error' => 'Impossible de supprimer un compte qui contient des opérations.']);
        }

        $account->delete();
        return redirect()->route('accounts.index')->with('success', 'Compte supprimé.');
    }
}