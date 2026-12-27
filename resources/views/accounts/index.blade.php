@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Comptes de Trésorerie</h2>
    @if(in_array(Auth::user()->role, ['econome']))
        <a href="{{ route('accounts.create') }}" class="btn btn-primary">+ Nouveau compte</a>
    @endif
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nom</th>
                    <th>Type</th>
                    <th>Numéro</th>
                    <th>Solde actuel</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($accounts as $account)
                <tr>
                    <td class="fw-bold">{{ $account->name }}</td>
                    <td><span class="badge bg-secondary">{{ $account->type }}</span></td>
                    <td>{{ $account->account_number ?? '-' }}</td>
                    <td class="fw-bold text-success">{{ number_format($account->current_balance, 0, ',', ' ') }} FCFA</td>
                    <td>
                        @if($account->is_active)
                            <span class="badge bg-success">Actif</span>
                        @else
                            <span class="badge bg-danger">Inactif</span>
                        @endif
                    </td>
                    <td>
                        @if(in_array(Auth::user()->role, ['econome']))
                            <a href="{{ route('accounts.edit', $account) }}" class="btn btn-sm btn-warning">Modifier</a>
                            <form action="{{ route('accounts.destroy', $account) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce compte ?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Supprimer</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection