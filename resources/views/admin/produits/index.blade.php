@extends('admin.layout')

@section('content')
<style>
    /* Container */
    .card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin: 20px auto;
        padding: 0;
        max-width: 100%;
    }

    /* Header */
    .card-header {
        display: flex;
        flex-direction: column;
        gap: 10px;
        padding: 20px;
        border-bottom: 1px solid #eee;
    }
    .card-header h2 {
        font-size: 22px;
        color: #333;
        display: flex;
        align-items: center;
        margin: 0;
    }
    .card-header h2 i {
        color: #4f46e5;
        margin-right: 8px;
    }
    .card-header a {
        align-self: flex-start;
        background: #4f46e5;
        color: #fff;
        padding: 8px 16px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: background 0.2s;
    }
    .card-header a:hover {
        background: #3730a3;
    }

    /* Table */
    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }
    thead {
        background: #eef2ff;
        color: #4338ca;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    th, td {
        padding: 12px 16px;
        text-align: left;
        border-bottom: 1px solid #f0f0f0;
    }
    tr:hover {
        background: #f9fafb;
    }
    td strong {
        color: #111;
    }

    /* Actions */
    .actions {
        display: flex;
        justify-content: center;
        gap: 10px;
    }
    .btn {
        padding: 6px 12px;
        font-size: 12px;
        border-radius: 5px;
        font-weight: 500;
        cursor: pointer;
        border: none;
        transition: background 0.2s;
    }
    .btn-edit {
        background: #e0e7ff;
        color: #3730a3;
    }
    .btn-edit:hover {
        background: #c7d2fe;
    }
    .btn-delete {
        background: #fee2e2;
        color: #b91c1c;
    }
    .btn-delete:hover {
        background: #fecaca;
    }
</style>

<div class="card">
    <!-- Header -->
    <div class="card-header">
        <h2><i class="fas fa-box-open"></i> Produits</h2>
        <a href="{{ route('admin.produits.create') }}">+ Ajouter Produit</a>
    </div>

    <!-- Table -->
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Nom du Produit</th>
                    <th>Catégorie</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($produits ?? [] as $produit)
                <tr>
                    <td><strong>{{ $produit->titre }}</strong></td>
                    <td>{{ $produit->categorie->nom ?? 'Produit inconnu' }}</td>
                    <td>{{ $produit->prix ?? '63.25' }} €</td>
                    <td>{{ $produit->stock ?? '25' }}</td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('admin.produits.edit', $produit->id) }}" class="btn btn-edit">Modifier</a>

                            <form action="{{ route('admin.produits.destroy', $produit->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align:center; padding: 20px; color: #888;">
                        Aucun produit trouvé.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
