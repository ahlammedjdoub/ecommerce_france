@extends('layouts.app')

@section('title', 'Mes Commandes')

@section('content')
<style>
    .container {
        max-width: 1000px;
        margin: 20px auto;

    }

    /* Header with flex */
    .header-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 32px;
    }

    .page-title {
        font-size: 2rem;
        font-weight: 800;
        color: #18306c;
        display: flex;
        align-items: center;
    }

    .page-title i {
        color: #dd4738;
        margin-right: 12px;
    }

    /* Link styled as button */
    .list-link {
        background-color: #18306c;
        color: #fff;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
        transition: background 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .list-link i {
        font-size: 1rem;
    }

    .list-link:hover {
        background-color: #0f1d3c;
    }

    /* Table wrapper */
    .table-wrapper {
        overflow-x: auto;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        border-radius: 10px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        border-radius: 10px;
        min-width: 600px;
    }

    thead {
        background-color: #18306c;
        color: #fff;
    }

    th, td {
        padding: 16px;
        text-align: left;
    }

    tbody tr {
        border-bottom: 1px solid #ddd;
        transition: background 0.2s;
    }

    tbody tr:hover {
        background-color: #f9f9f9;
    }

    /* Status buttons */
    .status-button, .status-label {
        display: inline-flex;
        align-items: center;
        padding: 8px 16px;
        border-radius: 10px;
        font-weight: 500;
        text-decoration: none;
    }

    .status-button {
        background-color: #18306c;
        color: white;
        transition: background 0.3s;
    }

    .status-button:hover {
        background-color: #0f1d3c;
    }

    .status-paid {
        background-color: #d1fae5;
        color: #047857;
    }

    .status-cancelled {
        background-color: #fee2e2;
        color: #b91c1c;
    }

    .status-other {
        background-color: #f3f4f6;
        color: #374151;
    }

    /* No orders */
    .no-orders {
        text-align: center;
        padding: 64px 16px;
        background-color: #f9fafb;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .no-orders i {
        font-size: 4rem;
        color: #9ca3af;
        margin-bottom: 16px;
    }

    .no-orders p {
        color: #6b7280;
        font-size: 1.125rem;
        margin-bottom: 16px;
    }

    .no-orders a {
        background-color: #18306c;
        color: white;
        padding: 12px 24px;
        border-radius: 10px;
        text-decoration: none;
        transition: background 0.3s;
    }

    .no-orders a:hover {
        background-color: #0f1d3c;
    }

    .no-orders i {
        margin-right: 8px;
    }
</style>

<div  class="container ">
    <div class="header-flex">
        <h2 class="page-title">
            <i class="fas fa-box-open"></i>
            Mes Commandes
        </h2>
        <a href="/list-commandes" class="list-link">
            <i class="fas fa-list"></i> Liste des produits commandés
        </a>
    </div>

    @if($commandes->count() > 0)
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Total</th>
                        <th>Statut</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($commandes as $commande)
                        <tr>
                            <td>#{{ $commande->id }}</td>
                            <td>{{ number_format($commande->total, 2) }} €</td>
                            <td>
                                @if($commande->statut == 'en attente')
                                    <a href="{{ route('payments.checkout', $commande->id) }}" class="status-button">
                                        <i class="fas fa-credit-card"></i> Payer maintenant
                                    </a>
                                @elseif($commande->statut == 'payee')
                                    <span class="status-label status-paid">
                                        <i class="fas fa-check-circle"></i> Payée
                                    </span>
                                @elseif($commande->statut == 'annulee')
                                    <span class="status-label status-cancelled">
                                        <i class="fas fa-times-circle"></i> Annulée
                                    </span>
                                @else
                                    <span class="status-label status-other">
                                        {{ ucfirst($commande->statut) }}
                                    </span>
                                @endif
                            </td>
                            <td>{{ $commande->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="no-orders">
            <i class="fas fa-receipt"></i>
            <p>Vous n’avez encore passé aucune commande.</p>
            <a href="/accueil"><i class="fas fa-store"></i> Voir les produits</a>
        </div>
    @endif
</div>
@endsection
