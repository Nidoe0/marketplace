@extends('layouts.app')

@section('content')
<h4>Dashboard Vendeur</h4>
<hr>
<div class="row mt-4">
    <div class="col-md-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Produits</h5>
                <h2>{{ $totalProducts }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Commandes</h5>
                <h2>{{ $totalOrders }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Revenus</h5>
                <h2>{{ $totalRevenue }} Ar</h2>
            </div>
        </div>
    </div>
</div>
@endsection
