@extends('layouts.app')

@section('content')
<h4>Mes Produits</h4>
<a href="#" class="btn btn-primary mb-3">+ Ajouter un produit</a>
<hr>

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
    Aucun produit pour le moment. <a href="#" class="alert-link">Créer un produit</a>
</div>
@endif
@endsection
