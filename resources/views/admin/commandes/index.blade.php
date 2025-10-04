@extends('admin.layout')

@section('content')
<div class="orders-container">

    <div class="orders-header">
        <h2>Toutes les Commandes ({{ $commandes->count() }})</h2>
    </div>

    <div class="table-wrapper">
        <table class="orders-table">
            <thead>
                <tr>
                    <th>ID de commande</th>
                    <th>Nom du Client</th>
                    <th>Date de commande</th>
                    <th>Statut</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($commandes ?? [] as $commande)
                <tr>
                    <td>{{ $commande->id }}</td>
                    <td>{{ $commande->user->nom ?? "Ayemn" }} {{ $commande->user->prenom ?? "Ayemn" }}</td>
                    <td>{{ $commande->created_at }}</td>
                    <td>
                        @php
                            $statut = $commande->statut ?? (collect(['Payée', 'Annulée', 'En attente'])->random());
                        @endphp
                        <span class="status
                            {{ $statut === 'payee' ? 'status-success' : '' }}
                            {{ $statut === 'Annulée' ? 'status-danger' : '' }}
                            {{ $statut === 'en attente' ? 'status-warning' : '' }}">
                            {{ $statut }}
                        </span>
                    </td>
                    <td>{{ $commande->total ?? '252.00' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- PURE CSS -->
<style>
.orders-container {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    overflow: hidden;
}
.orders-header {
    padding: 16px 24px;
    border-bottom: 1px solid #e5e7eb;
}
.orders-header h2 {
    font-size: 20px;
    color: #333;
    margin: 0;
}
.table-wrapper {
    overflow-x: auto;
}
.orders-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}
.orders-table th, .orders-table td {
    padding: 12px 16px;
    text-align: left;
    border-bottom: 1px solid #e5e7eb;
}
.orders-table th {
    background: #f9fafb;
    text-transform: uppercase;
    font-size: 12px;
    color: #666;
}
.orders-table tr:hover {
    background: #f9f9f9;
}
.status {
    display: inline-block;
    padding: 5px 10px;
    font-size: 12px;
    font-weight: 600;
    border-radius: 12px;
    line-height: 1.2;
}
.status-success {
    background: #e6f9f0; /* soft green */
    color: #0a8754;     /* strong readable green */
    border: 1px solid #b3e6d1;
}
.status-danger {
    background: #fdecea; /* soft red */
    color: #d93025;      /* readable red */
    border: 1px solid #f5c2c0;
}
.status-warning {
    background: #fff8e6; /* soft yellow */
    color: #b45309;      /* readable dark yellow/brown */
    border: 1px solid #ffe0a3;
}
</style>
@endsection
