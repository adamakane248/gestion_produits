@extends('layouts.app')

@section('content')
<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h4>Détails du produit</h4>
        </div>

        <div class="card-body">

            {{-- Nom du produit --}}
            <div class="mb-3">
                <h5><strong>Nom du produit :</strong></h5>
                <p>{{ $produit->nom }}</p>
            </div>

            {{-- Prix --}}
            <div class="mb-3">
                <h5><strong>Prix :</strong></h5>
                <p>{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</p>
            </div>

            {{-- Description (basée sur la colonne "details") --}}
            <div class="mb-3">
                <h5><strong>Description :</strong></h5>
                <p>{{ $produit->details ?? 'Aucune description fournie.' }}</p>
            </div>

            {{-- Image --}}
            @if ($produit->image)
                <div class="mb-3">
                    <h5><strong>Image :</strong></h5>
                    <img src="{{ asset('storage/' . $produit->image) }}"
                         alt="{{ $produit->nom }}"
                         class="img-fluid rounded"
                         style="max-width: 300px;">
                </div>
            @endif

            <div class="d-flex justify-content-between">
                <a href="{{ route('produits.index') }}" class="btn btn-secondary">
                    ⬅ Retour
                </a>

                <a href="{{ route('produits.edit', $produit->id) }}" class="btn btn-warning">
                    ✏️ Modifier
                </a>
            </div>

        </div>
    </div>

</div>
@endsection
