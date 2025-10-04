@extends('layouts.app')

@section('title', 'Mon Panier - France Équipements CHR')

@section('content')
<style>
    /* Container */
    .cart-container {
        width: 90%;
        max-width: 1200px;
        margin: 0 auto;
        padding: 3rem 0;
    }

    .cart-title {
        font-size: 2rem;
        font-weight: 800;
        color: #18306c;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
    }

    .cart-title i {
        margin-right: 0.75rem;
        color: #dd4738;
    }

    /* Table */
    .cart-table {
        width: 100%;
        background: #fff;
        border-radius: 8px;
        border-collapse: collapse;
        overflow: hidden;
    }

    .cart-table thead {
        background: #18306c;
        color: white;
    }

    .cart-table th,
    .cart-table td {
        padding: 1rem;
        text-align: center;
    }

    .cart-table th:first-child,
    .cart-table td:first-child {
        text-align: left;
    }

    .cart-table tr {
        border-bottom: 1px solid #e5e7eb;
        transition: background 0.2s ease-in-out;
    }



    /* Inputs */
    .quantity-input {
        width: 60px;
        padding: 0.4rem;
        border: 1px solid #ccc;
        border-radius: 6px;
        text-align: center;
    }

    .btn {
        display: inline-block;
        padding: 0.6rem 1rem;
        border-radius: 6px;
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 500;
        transition: background 0.2s ease-in-out;
        cursor: pointer;
        border: none;
    }

    .btn-primary {
        background: #18306c;
        color: #fff;
    }

    .btn-primary:hover {
        background: #0f1d3c;
    }

    .btn-danger {
        background: #dd4738;
        color: #fff;
    }

    .btn-danger:hover {
        background: #b73729;
    }

    .btn-large {
        font-size: 1.1rem;
        padding: 0.8rem 2rem;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    /* Empty cart */
    .empty-cart {
        text-align: center;
        padding: 4rem 1rem;
        background: #f9fafb;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }

    .empty-cart i {
        font-size: 4rem;
        color: #9ca3af;
        margin-bottom: 1rem;
    }

    .empty-cart p {
        color: #4b5563;
        font-size: 1.1rem;
        margin-bottom: 1rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .cart-table thead {
            display: none;
        }

        .cart-table,
        .cart-table tbody,
        .cart-table tr,
        .cart-table td {
            display: block;
            width: 100%;
        }

        .cart-table tr {
            margin-bottom: 1rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
        }

        .cart-table td {
            text-align: right;
            padding: 0.75rem 1rem;
            position: relative;
        }

        .cart-table td::before {
            content: attr(data-label);
            position: absolute;
            left: 1rem;
            font-weight: bold;
            text-align: left;
            color: #374151;
        }
    }
</style>

<div class="cart-container">
    <h2 class="cart-title">
        <i class="fas fa-shopping-cart"></i>
        Mon Panier  
    </h2>

    @if(session('panier') && count(session('panier')) > 0)
        <div class="table-wrapper">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Quantité</th>
                        <th>Prix</th>
                        <th>Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalGeneral = 0; @endphp
                    @foreach(session('panier') as $id => $details)
                        @php
                            $total = $details['prix'] * $details['quantite'];
                            $totalGeneral += $total;
                        @endphp
                        <tr>
                            <td data-label="Produit">{{ $details['titre'] }}</td>
                            <td data-label="Quantité">
                                <form action="{{ route('panier.update', $id) }}" method="POST" style="display:flex; gap:0.5rem; justify-content:center;">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="quantite" value="{{ $details['quantite'] }}" class="quantity-input" min="1">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                            </td>
                            <td data-label="Prix">{{ number_format($details['prix'], 2) }} €</td>
                            <td data-label="Total"><strong>{{ number_format($total, 2) }} €</strong></td>
                            <td data-label="Actions">
                                <form action="{{ route('panier.supprimer', $id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash-alt"></i> Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    <tr style="background:#f3f4f6; font-weight:bold; color:#18306c;">
                        <td colspan="3" style="text-align:right;">Total général</td>
                        <td colspan="2">{{ number_format($totalGeneral, 2) }} €</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Bouton Commander -->
        <div style="margin-top:2rem; text-align:right;">
            <form action="{{ route('commandes.store') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger btn-large">
                    <i class="fas fa-credit-card"></i> Passer la commande
                </button>
            </form>
        </div>
    @else 
        <div class="empty-cart">
            <i class="fas fa-shopping-basket"></i>
            <p>Votre panier est vide</p>
            <a href="/" class="btn btn-primary">
                Continuer mes achats
            </a>
        </div>
    @endif
</div>
@endsection
