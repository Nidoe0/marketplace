@extends('layouts.app')

@section('content')
<h4>Commandes</h4>
<hr>

@if($orders->count() > 0)
<table class="table table-striped">
    <thead>
        <tr>
            <th>#ID</th>
            <th>Client</th>
            <th>Total</th>
            <th>Statut</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($orders as $order)
        <tr>
            <td>#{{ $order->id }}</td>
            <td>{{ $order->user->name ?? 'N/A' }}</td>
            <td>{{ number_format($order->total, 2) }} Ar</td>
            <td>
                <span class="badge bg-{{ $order->status === 'confirmed' ? 'success' : ($order->status === 'pending' ? 'warning' : 'danger') }}">
                    {{ ucfirst($order->status) }}
                </span>
            </td>
            <td>{{ $order->created_at->format('d/m/Y') }}</td>
            <td>
                <button class="btn btn-sm btn-info">Détails</button>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
<div class="alert alert-info">
    Aucune commande pour le moment.
</div>
@endif
@endsection
