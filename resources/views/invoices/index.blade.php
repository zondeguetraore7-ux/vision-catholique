@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Factures Fournisseurs</h2>
    @if(in_array(Auth::user()->role, ['econome', 'tresorier']))
        <a href="{{ route('invoices.create') }}" class="btn btn-primary">+ Nouvelle facture</a>
    @endif
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>N° Facture</th><th>Fournisseur</th><th>Date</th><th>Échéance</th>
                    <th>Montant</th><th>Statut</th><th>Compte</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $invoice)
                <tr>
                    <td class="fw-bold">{{ $invoice->invoice_number }}</td>
                    <td>{{ $invoice->supplier->name }}</td>
                    <td>{{ $invoice->invoice_date }}</td>
                    <td>
                        @if($invoice->due_date)
                            {{ $invoice->due_date }}
                            @if($invoice->status !== 'paid' && \Carbon\Carbon::parse($invoice->due_date)->isPast())
                                <span class="badge bg-danger">En retard</span>
                            @endif
                        @else - @endif
                    </td>
                    <td class="fw-bold">{{ number_format($invoice->amount, 0, ',', ' ') }} FCFA</td>
                    <td>
                        @if($invoice->status === 'paid')
                            <span class="badge bg-success">Payée</span>
                        @elseif($invoice->status === 'partial')
                            <span class="badge bg-warning text-dark">Partielle</span>
                        @else
                            <span class="badge bg-danger">Non payée</span>
                        @endif
                    </td>
                    <td>{{ $invoice->account->name ?? '-' }}</td>
                    <td>
                        @if(in_array(Auth::user()->role, ['econome']))
                            @if($invoice->status !== 'paid')
                            <form action="{{ route('invoices.pay', $invoice) }}" method="POST" class="d-inline" onsubmit="return confirm('Marquer cette facture comme payée et créer une dépense ?');">
                                @csrf
                                <button class="btn btn-sm btn-success">Payer</button>
                            </form>
                            @endif
                            <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-sm btn-warning">Modifier</a>
                            <form action="{{ route('invoices.destroy', $invoice) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette facture ?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Supprimer</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Aucune facture.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $invoices->links() }}</div>
@endsection