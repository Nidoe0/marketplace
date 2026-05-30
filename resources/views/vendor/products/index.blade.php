@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
    <div>
        <h4 class="mb-0">Mes Produits</h4>
        <p class="text-muted mb-0">Gérez les produits disponibles dans la boutique.</p>
    </div>
    <a href="{{ route('vendor.products.create') }}" class="btn btn-primary">+ Ajouter un produit</a>
</div>
<hr>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($products->count() > 0)
<table class="table table-striped">
    <thead>
        <tr>
            <th>Nom</th>
            <th>Catégorie</th>
            <th>Prix</th>
            <th>Stock</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($products as $product)
        <tr>
            <td>{{ $product->name }}</td>
            <td>{{ $product->category->name ?? 'N/A' }}</td>
            <td>{{ number_format($product->price, 2) }} Ar</td>
            <td>{{ $product->stock }}</td>
            <td>
                <button class="btn btn-sm btn-warning">Éditer</button>
                <button class="btn btn-sm btn-danger">Supprimer</button>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
<div class="alert alert-info">
    Aucun produit pour le moment. <a href="{{ route('vendor.products.create') }}" class="alert-link">Créer un produit</a>
</div>
@endif
@endsection
