<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Supplier;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Helpers\AuditHelper;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with(['supplier', 'account'])->orderBy('invoice_date', 'desc')->paginate(15);
        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get();
        $accounts = Account::where('is_active', true)->get();
        return view('invoices.create', compact('suppliers', 'accounts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_number' => 'required|string|max:100|unique:invoices,invoice_number',
            'supplier_id' => 'required|exists:suppliers,id',
            'invoice_date' => 'required|date',
            'due_date' => 'nullable|date',
            'amount' => 'required|numeric|min:1',
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'account_id' => 'nullable|exists:accounts,id',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['status'] = 'unpaid';

        $invoice = Invoice::create($validated);

        AuditHelper::log('create', 'Invoice', $invoice->id,
            'Facture créée : ' . $invoice->invoice_number . ' - ' . number_format($invoice->amount, 0, ',', ' ') . ' FCFA');

        return redirect()->route('invoices.index')->with('success', 'Facture enregistrée.');
    }

    public function edit(Invoice $invoice)
    {
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get();
        $accounts = Account::where('is_active', true)->get();
        return view('invoices.edit', compact('invoice', 'suppliers', 'accounts'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'invoice_number' => 'required|string|max:100|unique:invoices,invoice_number,' . $invoice->id,
            'supplier_id' => 'required|exists:suppliers,id',
            'invoice_date' => 'required|date',
            'due_date' => 'nullable|date',
            'amount' => 'required|numeric|min:1',
            'status' => 'required|in:unpaid,partial,paid',
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'account_id' => 'nullable|exists:accounts,id',
        ]);

        $invoice->update($validated);
        AuditHelper::log('update', 'Invoice', $invoice->id, 'Facture modifiée : ' . $invoice->invoice_number);

        return redirect()->route('invoices.index')->with('success', 'Facture mise à jour.');
    }

    public function destroy(Invoice $invoice)
    {
        $number = $invoice->invoice_number;
        $invoice->delete();
        AuditHelper::log('delete', 'Invoice', $invoice->id, 'Facture supprimée : ' . $number);

        return redirect()->route('invoices.index')->with('success', 'Facture supprimée.');
    }

    /**
     * Marquer la facture comme payée et créer une dépense correspondante.
     */
    public function pay(Invoice $invoice)
    {
        if ($invoice->status === 'paid') {
            return back()->withErrors(['error' => 'Cette facture est déjà payée.']);
        }

        if (!$invoice->account_id) {
            return back()->withErrors(['error' => 'Aucun compte associé à cette facture.']);
        }

        $account = Account::find($invoice->account_id);
        if ($account->current_balance < $invoice->amount) {
            return back()->withErrors(['error' => 'Solde insuffisant sur le compte ' . $account->name]);
        }

        // Créer une transaction de dépense
        $transaction = \App\Models\Transaction::create([
            'date' => now()->toDateString(),
            'type' => 'depense',
            'category' => $invoice->category ?? 'Fournisseur',
            'description' => 'Paiement facture ' . $invoice->invoice_number . ' - ' . $invoice->supplier->name,
            'amount' => $invoice->amount,
            'account_id' => $account->id,
            'created_by' => Auth::id(),
        ]);

        $account->current_balance -= $invoice->amount;
        $account->save();

        $invoice->update(['status' => 'paid']);

        AuditHelper::log('update', 'Invoice', $invoice->id, 'Facture payée : ' . $invoice->invoice_number);

        return redirect()->route('invoices.index')->with('success', 'Facture payée et dépense enregistrée.');
    }
}