@extends('layouts.app')

@section('title', 'Acceuil - France Équipements CHR')

@section('content')

<style>
    /* Container */
    .products-section { padding: 3rem 0; background-color: #f9fafb; }
    .container { width: 90%; max-width: 1200px; margin: 0 auto; }

    /* Heading */
    .products-section h3 {
        font-size: 2rem;
        font-weight: 800;
        color: #18306c;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
    }
    .products-section h3 i { color: #dd4738; margin-right: 0.5rem; }

     .category-filter {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 0.75rem;
        margin-bottom: 2rem;
    }

    .category-item {
        padding: 0.6rem 1.2rem;
        background-color: #fff;
        border: 2px solid #e0e0e0;
        border-radius: 2rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
        font-size: 0.95rem;
        font-weight: 500;
        color: #333;
        text-decoration: none;
        white-space: nowrap;
    }

    .category-item:hover {
        border-color: #18306c;
        background-color: #eaf0ff;
        color: #18306c;
    }

    .category-item.active {
        border-color: #dd4738;
        background-color: #dd4738;
        color: #fff;
        font-weight: 600;
    }

    @media(max-width: 768px) {
        .category-item {
            flex: 1 1 calc(50% - 0.75rem);
        }
    }

    @media(max-width: 480px) {
        .category-item {
            flex: 1 1 100%;
        }
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(1, 1fr);
        gap: 2rem;
    }
    @media(min-width: 640px) { .products-grid { grid-template-columns: repeat(2, 1fr); } }
    @media(min-width: 768px) { .products-grid { grid-template-columns: 30% 30% 30%; } }
    @media(min-width: 1024px) { .products-grid {

        grid-template-columns: 30% 30% 30%;

    } }

     .product-card {
        background-color: #fff;
        border-radius: 1rem;
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        box-shadow: 0 1px 6px rgba(0,0,0,0.1);
        transition: box-shadow 0.3s;
    }
    .product-card:hover { box-shadow: 0 8px 20px rgba(0,0,0,0.2); }

    .product-card img {
        height: 10rem;
        object-fit: contain;
        margin-bottom: 1rem;
    }

    .product-card h4 {
        font-size: 1.25rem;
        font-weight: 600;
        color: #333;
        margin-bottom: 0.5rem;
    }

    .product-card p.description {
        font-size: 0.875rem;
        color: #555;
        margin-bottom: 1rem;
    }

    .product-card p.price {
        font-size: 1.125rem;
        font-weight: 700;
        color: #dd4738;
        margin-bottom: 1rem;
    }


    .product-card .actions {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
        margin-top: auto;
    }

    .product-card button {
        flex: 1;
        max-width: 140px;
        padding: 0.5rem 1rem;
        border: none;
        border-radius: 0.5rem;
        color: #fff;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        font-weight: 500;
        transition: background 0.3s ease;
    }

    .add-cart { background-color: #18306c; }
    .add-cart:hover { background-color: #0f1d3c; }

    .order-now { background-color: #dd4738; }
    .order-now:hover { background-color: #b73729; }

    .product-card button i { margin-right: 0.5rem; }
</style>

<section class="products-section">
    <div class="container">
        <h3>
            <i class="fas fa-store"></i>
            Nos Produits
        </h3>

         <div class="category-filter">
            <a href="{{ route('catalogue.index') }}"
               class="category-item {{ request('categorie') ? '' : 'active' }}">
               Toutes
            </a>

            @foreach($categories as $categorie)
                <a href="{{ route('catalogue.index', ['categorie' => $categorie->id]) }}"
                   class="category-item {{ request('categorie') == $categorie->id ? 'active' : '' }}">
                   {{ $categorie->nom }}
                </a>
            @endforeach
        </div>

         <div class="products-grid">
            @foreach($produits as $produit)
                <div class="product-card">
                    <img src="{{ $produit->image ? asset('storage/'.$produit->image) : asset('images/default.png') }}" alt="{{ $produit->titre }}">
                    <h4>{{ $produit->titre }}</h4>
                    <p class="description">{{ Str::limit($produit->description, 70) }}</p>
                    <p class="price">{{ number_format($produit->prix, 2) }} €</p>

                    <div class="actions">
                        <form action="{{ route('panier.ajouter', $produit->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="add-cart"><i class="fas fa-cart-plus"></i> Ajouter</button>
                        </form>

                        <form action="{{ route('commandes.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="produit_id" value="{{ $produit->id }}">
                            <input type="hidden" name="quantite" value="1">
                            <button type="submit" class="order-now"><i class="fas fa-bolt"></i> Commander</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
