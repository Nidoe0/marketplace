@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="m-0">Tableau de bord vendeur</h4>
        <small class="text-muted">Aperçu professionnel</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('vendor.products.index') }}" class="btn btn-outline-secondary">Mes produits</a>
        <a href="{{ route('vendor.products.create') }}" class="btn btn-primary">Ajouter produit</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="me-3 display-6 text-success"><i class="bi bi-box-seam"></i></div>
                <div>
                    <h6 class="card-subtitle text-muted">Produits</h6>
                    <h3 class="mb-0">{{ $totalProducts }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="me-3 display-6 text-primary"><i class="bi bi-receipt"></i></div>
                <div>
                    <h6 class="card-subtitle text-muted">Commandes</h6>
                    <h3 class="mb-0">{{ $totalOrders }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="me-3 display-6 text-warning"><i class="bi bi-currency-dollar"></i></div>
                <div>
                    <h6 class="card-subtitle text-muted">Revenus</h6>
                    <h3 class="mb-0">{{ number_format($totalRevenue, 0, ',', ' ') }} Ar</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4 g-3">
    <div class="col-lg-7">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h6 class="card-title">Aperçu rapide</h6>
                <canvas id="dashboardChart" height="140"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h6 class="card-title">Dernières commandes</h6>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Réf</th>
                                <th>Client</th>
                                <th>Montant</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                            <tr>
                                <td>#{{ $order->id }}</td>
                                <td>{{ $order->customer_name ?? ($order->user->name ?? '—') }}</td>
                                <td>{{ number_format($order->total, 0, ',', ' ') }} Ar</td>
                                <td><span class="badge bg-{{ $order->status == 'confirmed' ? 'success' : 'secondary' }}">{{ ucfirst($order->status) }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted">Aucune commande récente</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('dashboardChart').getContext('2d');
        const data = {
            labels: ['Produits','Commandes','Revenus'],
            datasets: [{
                label: 'Indicateurs',
                data: [{{ $totalProducts }}, {{ $totalOrders }}, {{ $totalRevenue }}],
                backgroundColor: ['#198754','#0d6efd','#ffc107'],
            }]
        };
        new Chart(ctx, { type: 'bar', data: data, options: { responsive: true, plugins: {legend:{display:false}} } });
    });
</script>
@endsection
