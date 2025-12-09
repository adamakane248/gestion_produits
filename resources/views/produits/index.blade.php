@extends('layouts.app')

@section('content')
<div class="container py-12">
    <a href="{{ route('produits.create') }}" class="btn btn-primary mb-3">Ajouter Produit</a>

    <table class="table table-bordered">
        <tr>
            <th>Nom</th>
            <th>Prix</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>

        @foreach($products as $product)
        <tr>
            <td>{{ $product->nom }}</td>
            <td>{{ $product->prix }}</td>
            <td>
@if($produit->image)
    <img src="{{ asset('storage/'.$produit->image) }}"
         alt="Photo du produit"
         class="img-fluid"
         style="width: 100%; height: 240px; object-fit: cover;">
@else
    <div class="d-flex align-items-center justify-content-center bg-light" style="height:240px;">
        <span style="font-size:50px;">🌿</span>
    </div>
@endif
            </td>
            <td>
                <a href="{{ route('produits.show', $product->id) }}" class="btn btn-info btn-sm">Voir</a>
                <a href="{{ route('produits.edit', $product->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                <p class="text-muted mb-1">Catégorie : <strong>{{ $produit->categorie }}</strong>  </p>
                <form action="{{ route('produits.destroy', $product->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection
