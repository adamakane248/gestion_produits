@extends('layouts.app')
@section('content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body{
        background:#f4faf6;
    }

    .product-form-card{
        background:white;
        border-radius:25px;
        padding:30px;
        box-shadow:0 10px 20px rgba(46,125,50,0.15);
    }

    .product-form-card h1{
        color:#1b5e20;
        font-weight:800;
        margin-bottom:25px;
        text-align:center;
    }

    label{
        color:#2e7d32;
        font-weight:600;
    }

    .form-control{
        border-radius:15px;
        padding:12px;
    }

    .btn-success{
        background:#2e7d32;
        border:none;
        padding:12px 30px;
        border-radius:50px;
        font-weight:600;
        color:white;
    }

    .btn-success:hover{
        background:#1b5e20;
    }

    .back-btn{
        text-decoration: none;
        color:#2e7d32;
        font-weight:600;
    }
</style>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="product-form-card">

                <h1>🌿 Ajouter un nouveau produit</h1>

                {{-- Affichage des erreurs --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- FORMULAIRE --}}
                <form action="{{ route('produits.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="nom">Nom du produit</label>
                        <input type="text" class="form-control" name="nom" required>
                    </div>
<div class="mb-3">
    <label for="categorie" class="form-label">Catégorie</label>
    <input type="text"
           class="form-control @error('categorie') is-invalid @enderror"
           id="categorie"
           name="categorie"
           value="{{ old('categorie') }}"
           required>
    @error('categorie')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

                    <div class="mb-3">
                        <label for="details">Détails du produit</label>
                        <textarea class="form-control" name="details" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="prix">Prix du produit (FCFA)</label>
                        <input type="number" step="0.01" class="form-control" name="prix" required>
                    </div>

                    <div class="mb-4">
                        <label for="image">Image du produit</label>
                        <input type="file" class="form-control" name="image" required>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-success">
                            Ajouter le produit
                        </button>
                    </div>
                </form>

                <div class="text-center mt-4">
                    <a href="{{ route('dashboard') }}" class="back-btn">
                        ← Retour au dashboard
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

