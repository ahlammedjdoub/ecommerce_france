@extends('layouts.app')

@section('title', 'Mes Commandes')

@section('content')
<style>

    .page-title {
        font-size: 1.75rem;
        font-weight: bold;
        margin-bottom: 24px;
    }

    .table-wrapper {
        overflow-x: auto;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        border-radius: 12px;
        background: #fff;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    thead {
        background-color: #18306c;
        color: #fff;
    }

    th, td {
        padding: 12px 16px;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
    }

    tbody tr:hover {
        background-color: #f9fafb;
    }

    td.center {
        text-align: center;
    }

    .order-id {
        font-weight: bold;
        color: #18306c;
    }

    .status {
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.875rem;
    }
    .status.en-attente { background: #fef3c7; color: #92400e; }
    .status.payee { background: #d1fae5; color: #047857; }
    .status.annulee { background: #fee2e2; color: #b91c1c; }

    .no-orders {
        text-align: center;
        padding: 48px 16px;
        color: #4b5563;
    }

    .no-orders a {
        display: inline-block;
        margin-top: 16px;
        padding: 10px 20px;
        background: #18306c;
        color: #fff;
        border-radius: 8px;
        text-decoration: none;
    }
    .no-orders a:hover {
        background: #0f1d3c;
    }
</style>

<div  >
    <h2 class="page-title">Mes Commandes</h2>

    @if($commandes->count() > 0)
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Commande</th>
                        <th>Produit</th>
                        <th class="center">Quantité</th>
                        <th class="center">Prix Unitaire</th>
                        <th class="center">Total</th>
                        <th class="center">Statut</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($commandes as $commande)
                        @foreach($commande->produits as $produit)
                            <tr>
                                <td class="order-id">#{{ $commande->id }}</td>
                                <td>{{ $produit->titre }}</td>
                                <td class="center">{{ $produit->pivot->quantite }}</td>
                                <td class="center">{{ number_format($produit->pivot->prix_unitaire, 2) }} €</td>
                                <td class="center">{{ number_format($produit->pivot->prix_unitaire * $produit->pivot->quantite, 2) }} €</td>
                                <td class="center">
                                    <span class="status {{ $commande->statut }}">
                                        {{ ucfirst($commande->statut) }}
                                    </span>
                                </td>
                                <td>{{ $commande->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="no-orders">
            <p>Vous n’avez encore passé aucune commande.</p>
            <a href="/accueil">Voir les produits</a>
        </div>
    @endif
</div>
@endsection
