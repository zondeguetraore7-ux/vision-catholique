<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Helpers\AuditHelper;

class DonationController extends Controller
{
    /**
     * Liste des dons
     */
    public function index()
    {
        $donations = Donation::with('account')
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(15);

        return view('donations.index', compact('donations'));
    }
public function summary()
{
    $donationsByType = Donation::selectRaw('type, SUM(amount) as total, COUNT(*) as count')
        ->groupBy('type')
        ->get();

    $recentDonations = Donation::with('account')
        ->orderBy('date', 'desc')
        ->orderBy('id', 'desc')
        ->take(5)
        ->get();

    return view('donations.summary', compact('donationsByType', 'recentDonations'));
}


    /**
     * Formulaire de création
     */
    public function create()
    {
        $accounts = Account::where('is_active', true)->get();
        return view('donations.create', compact('accounts'));
    }

    /**
     * Enregistrement d'un nouveau don
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'type' => 'required|in:offrande_messe,dime,don_special,charite,autre',
            'amount' => 'required|numeric|min:1',
            'donor_name' => 'nullable|string|max:255',
            'donor_phone' => 'nullable|string|max:20',
            'mass_intention' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'account_id' => 'required|exists:accounts,id',
        ]);

        // Utilisateur connecté (ou 1 par défaut)
        $validated['created_by'] = Auth::id() ?? 1;

        // Création du don
        $donation = Donation::create($validated);

        // Mise à jour du solde du compte
        $account = Account::find($validated['account_id']);
        if ($account) {
            $account->current_balance += $validated['amount'];
            $account->save();
        }

        // Journalisation d'audit
        AuditHelper::log(
            'create',
            'Donation',
            $donation->id,
            'Don créé : ' . number_format($donation->amount, 0, ',', ' ') . ' FCFA (' . $donation->type . ') - Donateur : ' . ($donation->donor_name ?? 'Anonyme')
        );

        return redirect()->route('donations.index')
            ->with('success', 'Don enregistré avec succès.');
    }

    /**
     * Formulaire de modification
     */
    public function edit(Donation $donation)
    {
        $accounts = Account::where('is_active', true)->get();
        return view('donations.edit', compact('donation', 'accounts'));
    }

    /**
     * Mise à jour d'un don
     */
    public function update(Request $request, Donation $donation)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'type' => 'required|in:offrande_messe,dime,don_special,charite,autre',
            'amount' => 'required|numeric|min:1',
            'donor_name' => 'nullable|string|max:255',
            'donor_phone' => 'nullable|string|max:20',
            'mass_intention' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'account_id' => 'required|exists:accounts,id',
        ]);

        // Annuler l'ancien impact sur l'ancien compte
        $oldAccount = Account::find($donation->account_id);
        if ($oldAccount) {
            $oldAccount->current_balance -= $donation->amount;
            $oldAccount->save();
        }

        $donation->update($validated);

        // Appliquer le nouvel impact sur le nouveau compte
        $newAccount = Account::find($validated['account_id']);
        if ($newAccount) {
            $newAccount->current_balance += $validated['amount'];
            $newAccount->save();
        }

        // Journalisation d'audit
        AuditHelper::log(
            'update',
            'Donation',
            $donation->id,
            'Don modifié : ' . number_format($donation->amount, 0, ',', ' ') . ' FCFA (' . $donation->type . ')'
        );

        return redirect()->route('donations.index')
            ->with('success', 'Don modifié avec succès.');
    }

    /**
     * Suppression d'un don
     */
    public function destroy(Donation $donation)
    {
        // Annuler l'impact sur le compte
        $account = Account::find($donation->account_id);
        if ($account) {
            $account->current_balance -= $donation->amount;
            $account->save();
        }

        $donationId = $donation->id;
        $amount = $donation->amount;
        $type = $donation->type;

        $donation->delete();

        // Journalisation d'audit
        AuditHelper::log(
            'delete',
            'Donation',
            $donationId,
            'Don supprimé : ' . number_format($amount, 0, ',', ' ') . ' FCFA (' . $type . ')'
        );

        return redirect()->route('donations.index')
            ->with('success', 'Don supprimé.');
    }

    /**
     * Génération du reçu PDF
     */
    public function receipt(Donation $donation)
{
    ob_clean();
    ob_end_flush();
    
    $donation->load('account');
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('donations.receipt', compact('donation'));
    return $pdf->download('recu_' . $donation->id . '_' . $donation->date . '.pdf');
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