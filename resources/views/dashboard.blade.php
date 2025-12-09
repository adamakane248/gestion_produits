@extends('layouts.app')

@section('content')
    <style>
        body{
            background:#f4faf6;
            font-family: 'Segoe UI', sans-serif;
        }

        .dashboard-title{
            color:#1b5e20;
            font-weight:800;
        }

        .product-card{
            background:#ffffff;
            border-radius:18px;
            box-shadow:0 8px 20px rgba(0,0,0,0.06);
            overflow:hidden;
            transition:transform 0.2s ease, box-shadow 0.2s ease;
            height:100%;
            display:flex;
            flex-direction:column;
        }

        .product-card:hover{
            transform:translateY(-4px);
            box-shadow:0 14px 30px rgba(0,0,0,0.08);
        }

        .product-image-wrapper{
            position:relative;
            height:180px;
            overflow:hidden;
        }

        .product-image-wrapper img{
            width:100%;
            height:100%;
            object-fit:cover;
        }

        .product-badge{
            position:absolute;
            right:15px;
            bottom:15px;
            background:#09c529;
            color:#fff;
            padding:4px 14px;
            border-radius:50px;
            font-size:12px;
            font-weight:600;
        }

        .product-body{
            padding:16px 18px 10px 18px;
            flex:1;
        }

        .product-title{
            font-size:18px;
            font-weight:700;
            color:#1b5e20;
            margin-bottom:4px;
        }

        .product-subtitle{
            font-size:13px;
            color:#666;
            margin-bottom:8px;
        }

        .product-price{
            font-size:16px;
            font-weight:700;
            color:#1b5e20;
        }

        .product-price small{
            display:block;
            font-size:11px;
            color:#777;
            font-weight:500;
        }

        .product-footer{
            padding:10px 18px 16px 18px;
        }

        .product-actions{
            display:flex;
            gap:8px;
            margin-top:8px;
        }

        .product-actions .btn{
            flex:1;
            font-size:12px;
            font-weight:600;
            border-radius:20px;
        }
    </style>

    <div class="container py-5">
        {{-- En-tête --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="dashboard-title mb-1">Nos produits</h1>
                <p class="text-muted mb-0">Gérez vos produits : consulter, modifier, supprimer.</p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('produits.create') }}" class="btn btn-success rounded-pill px-4">
                    + Ajouter produit
                </a>
                <a href="{{ route('produits.index') }}" class="btn btn-outline-success rounded-pill px-4">
                    Voir tous
                </a>
            </div>
        </div>

        {{-- Message de succès --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Si aucun produit --}}
        @if($produits->isEmpty())
            <div class="alert alert-info text-center">
                Aucun produit pour le moment. Cliquez sur <strong>Ajouter produit</strong>.
            </div>
        @else
            {{-- Grille : 3 cartes par ligne --}}
            <div class="row g-4">
                @foreach($produits as $produit)
                    <div class="col-md-4">
                        <div class="product-card">
                            {{-- Image + badge catégorie --}}
                            <div class="product-image-wrapper">
                                @if($produit->image)
                                    <img src="{{ asset('storage/' . $produit->image) }}" alt="{{ $produit->nom }}">
                                @else
                                    <img src="https://via.placeholder.com/400x250?text=Sans+image" alt="Sans image">
                                @endif

                                @if(!empty($produit->categorie))
                                    <span class="product-badge">
                                        {{ $produit->categorie }}
                                    </span>
                                @endif
                            </div>

                            {{-- Contenu --}}
                            <div class="product-body">
                                <h5 class="product-title">{{ $produit->nom }}</h5>

                                @if(!empty($produit->details))
                                    <p class="product-subtitle">
                                        {{ \Illuminate\Support\Str::limit($produit->details, 60) }}
                                    </p>
                                @endif

                                <div class="product-price">
                                    {{ number_format($produit->prix, 0, ',', ' ') }} FCFA
                                    <small>Prix du produit</small>
                                </div>
                            </div>

                            {{-- Footer : boutons --}}
                            <div class="product-footer">
                                <div class="product-actions">
                                    {{-- Voir + (un seul) --}}
                                    <a href="{{ route('produits.show', $produit->id) }}"
                                       class="btn btn-primary">
                                        Voir +
                                    </a>

                                    {{-- Modifier --}}
                                    <a href="{{ route('produits.edit', $produit->id) }}"
                                       class="btn btn-warning text-white">
                                        Modifier
                                    </a>

                                    {{-- Supprimer (rouge) --}}
                                    <form action="{{ route('produits.destroy', $produit->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Supprimer ce produit ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
