@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h2>Dons & Offrandes</h2>

    <div class="d-flex gap-2 align-items-center">
        {{-- Liste déroulante Dons & Offrandes --}}
        <div class="dropdown">
            <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                Dons & Offrandes
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('donations.index') }}">Nouveau don</a></li>
                <li><a class="dropdown-item" href="{{ route('donations.summary') }}">Résumer</a></li>
            </ul>
        </div>

        @if(in_array(Auth::user()->role, ['econome', 'tresorier']))
            <a href="{{ route('donations.create') }}" class="btn btn-primary">+ Nouveau don</a>
        @endif

        <a href="{{ route('donations.export.excel') }}" class="btn btn-success">📊 Exporter Excel</a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Montant</th>
                    <th>Donateur</th>
                    <th>Compte</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($donations as $donation)
                <tr>
                    <td>{{ $donation->date }}</td>
                    <td><span class="badge bg-info text-dark">{{ $donation->type }}</span></td>
                    <td class="fw-bold">{{ number_format($donation->amount, 0, ',', ' ') }} FCFA</td>
                    <td>{{ $donation->donor_name ?? 'Anonyme' }}</td>
                    <td>{{ $donation->account->name }}</td>
                    <td>
                        <a href="{{ route('donations.receipt', $donation) }}" class="btn btn-sm btn-info text-white">Reçu</a>

                        @if(in_array(Auth::user()->role, ['econome', 'tresorier']))
                            <a href="{{ route('donations.edit', $donation) }}" class="btn btn-sm btn-warning">Modifier</a>
                            <form action="{{ route('donations.destroy', $donation) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce don ?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Supprimer</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">Aucun don enregistré pour le moment.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $donations->links() }}
</div>
@endsection