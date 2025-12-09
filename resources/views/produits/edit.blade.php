@extends('layouts.app')

@section('content')
<style>
    body{
        background:#f4faf6;
        font-family: 'Segoe UI', sans-serif;
    }

    .edit-wrapper{
        min-height:100vh;
        display:flex;
        align-items:flex-start;
        justify-content:center;
        padding:40px 0;
    }

    .edit-card{
        background:#fff;
        border-radius:24px;
        box-shadow:0 10px 25px rgba(0,0,0,0.06);
        padding:30px 35px;
        max-width:700px;
        width:100%;
    }

    .edit-title{
        font-size:24px;
        font-weight:700;
        color:#1b5e20;
        margin-bottom:5px;
    }

    .edit-subtitle{
        color:#777;
        margin-bottom:25px;
    }

    .form-label{
        font-weight:600;
        color:#444;
        margin-bottom:6px;
    }

    .form-control, textarea{
        width:100%;
        border-radius:14px;
        border:1px solid #e0e0e0;
        padding:10px 12px;
        font-size:14px;
        outline:none;
    }

    .form-control:focus, textarea:focus{
        border-color:#2e7d32;
        box-shadow:0 0 0 2px rgba(46,125,50,0.15);
    }

    textarea{
        resize:vertical;
        min-height:90px;
    }

    .btn-primary-save{
        background:#2e7d32;
        border:none;
        border-radius:999px;
        padding:10px 26px;
        color:#fff;
        font-weight:600;
    }

    .btn-secondary-back{
        border-radius:999px;
        padding:9px 24px;
        border:2px solid #2e7d32;
        color:#2e7d32;
        background:transparent;
        font-weight:600;
    }

    .btn-secondary-back:hover{
        background:#2e7d32;
        color:#fff;
    }

    .current-image{
        border-radius:16px;
        max-height:180px;
        object-fit:cover;
    }
</style>

<div class="edit-wrapper">
    <div class="edit-card">

        <h1 class="edit-title">Modifier le produit</h1>
        <p class="edit-subtitle">Mets à jour les informations puis enregistre les changements.</p>

        {{-- Messages d’erreur éventuels --}}
        @if ($errors->any())
            <div class="alert alert-danger mb-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('produits.update', $produit->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Nom --}}
            <div class="mb-3">
                <label for="nom" class="form-label">Nom du produit</label>
                <input type="text"
                       id="nom"
                       name="nom"
                       class="form-control"
                       value="{{ old('nom', $produit->nom) }}"
                       required>
            </div>

            {{-- Catégorie --}}
            <div class="mb-3">
                <label for="categorie" class="form-label">Catégorie</label>
                <input type="text"
                       id="categorie"
                       name="categorie"
                       class="form-control"
                       value="{{ old('categorie', $produit->categorie) }}"
                       required>
            </div>

            {{-- Détails --}}
            <div class="mb-3">
                <label for="details" class="form-label">Détails</label>
                <textarea id="details"
                          name="details"
                          class="form-control"
                          rows="3">{{ old('details', $produit->details) }}</textarea>
            </div>

            {{-- Prix --}}
            <div class="mb-3">
                <label for="prix" class="form-label">Prix (FCFA)</label>
                <input type="number"
                       step="0.01"
                       id="prix"
                       name="prix"
                       class="form-control"
                       value="{{ old('prix', $produit->prix) }}"
                       required>
            </div>

            {{-- Image actuelle --}}
            @if($produit->image)
                <div class="mb-3">
                    <label class="form-label">Image actuelle</label><br>
                    <img src="{{ asset('storage/'.$produit->image) }}"
                         alt="{{ $produit->nom }}"
                         class="current-image">
                </div>
            @endif

            {{-- Nouvelle image --}}
            <div class="mb-4">
                <label for="image" class="form-label">Nouvelle image (laisser vide pour garder l’actuelle)</label>
                <input type="file" id="image" name="image" class="form-control">
            </div>

            {{-- Boutons --}}
            <div class="d-flex justify-content-between align-items-center">
                <a href="{{ route('dashboard') }}" class="btn btn-secondary-back">← Retour au tableau de bord</a>
                <button type="submit" class="btn btn-primary-save">
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
