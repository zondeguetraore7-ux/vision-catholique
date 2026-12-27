<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use App\Helpers\AuditHelper;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::orderBy('name')->paginate(15);
        return view('suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email',
            'address' => 'nullable|string|max:255',
            'tax_id' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        $supplier = Supplier::create($validated);
        AuditHelper::log('create', 'Supplier', $supplier->id, 'Fournisseur créé : ' . $supplier->name);

        return redirect()->route('suppliers.index')->with('success', 'Fournisseur créé.');
    }

    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email',
            'address' => 'nullable|string|max:255',
            'tax_id' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $supplier->update($validated);
        AuditHelper::log('update', 'Supplier', $supplier->id, 'Fournisseur modifié : ' . $supplier->name);

        return redirect()->route('suppliers.index')->with('success', 'Fournisseur mis à jour.');
    }

    public function destroy(Supplier $supplier)
    {
        if ($supplier->invoices()->count() > 0) {
            return back()->withErrors(['error' => 'Impossible de supprimer un fournisseur avec des factures.']);
        }

        $name = $supplier->name;
        $supplier->delete();
        AuditHelper::log('delete', 'Supplier', $supplier->id, 'Fournisseur supprimé : ' . $name);

        return redirect()->route('suppliers.index')->with('success', 'Fournisseur supprimé.');
    }
}