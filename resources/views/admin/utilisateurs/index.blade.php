@extends('admin.layout')

@section('content')
<div class="card-container page-container">

     <div class="card-header">
        <h2><i class="fas fa-users"></i> Utilisateurs</h2>
    </div>

    <div class="table-wrapper">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>ID Utilisateur</th>
                    <th>Nom Complet</th>
                    <th>Date d'inscription</th>
                    <th>Nombre de Commandes</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($utilisateurs ?? [] as $utilisateur)
                <tr>
                    <td>{{ $utilisateur->id ?? '—' }}</td>
                    <td>{{ $utilisateur->nom ?? '—' }}</td>
                    <td>{{ $utilisateur->created_at ? $utilisateur->created_at->format('d-m-Y') : '—' }}</td>
                    <td>
{{ count($utilisateur->commandes) }}

                    </td>
                    <td class="text-center">
                        <div class="action-buttons">
                            <form action="{{ route('admin.utilisateurs.destroy', $utilisateur->id) }}" method="POST" onsubmit="return confirm('Supprimer cet utilisateur ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete">
                                    <i class="fas fa-trash"></i> Supprimer
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="empty-message">Aucun utilisateur trouvé</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
/* Card container */
.card-container {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    margin: 20px auto;
    padding: 0;
    overflow: hidden;
}

/* Header */
.card-header {
    display: flex;
    flex-direction: column;
    gap: 12px;
    padding: 20px;
    border-bottom: 1px solid #eee;
}
.card-header h2 {
    font-size: 22px;
    font-weight: bold;
    color: #333;
    display: flex;
    align-items: center;
    gap: 8px;
}
.card-header h2 i { color: #4f46e5; }
.card-header .btn-primary {
    align-self: flex-start;
    background: #4f46e5;
    color: white;
    padding: 8px 16px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    transition: background 0.2s;
}
.card-header .btn-primary:hover {
    background: #3730a3;
}

/* Table */
.table-wrapper { overflow-x: auto; }
.custom-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
    color: #444;
}
.custom-table thead {
    background: #eef2ff;
    color: #4338ca;
    text-transform: uppercase;
    font-size: 12px;
    letter-spacing: 0.05em;
}
.custom-table th,
.custom-table td {
    padding: 12px 20px;
    text-align: left;
}
.custom-table tbody tr {
    border-top: 1px solid #eee;
    transition: background 0.2s;
}
.custom-table tbody tr:hover {
    background: #f9fafb;
}

/* Actions */
.action-buttons {
    display: flex;
    justify-content: center;
    gap: 8px;
}
.btn-edit, .btn-delete {
    padding: 6px 12px;
    border-radius: 5px;
    font-size: 12px;
    font-weight: 500;
    text-decoration: none;
    transition: background 0.2s;
    cursor: pointer;
}
.btn-edit {
    background: #e0e7ff;
    color: #3730a3;
    border: none;
}
.btn-edit:hover { background: #c7d2fe; }
.btn-delete {
    background: #fee2e2;
    color: #b91c1c;
    border: none;
}
.btn-delete:hover { background: #fecaca; }

/* Empty */
.empty-message {
    text-align: center;
    padding: 40px 0;
    color: #999;
    font-size: 14px;
}
.text-center { text-align: center; }

/* Container */
.page-container {
    max-width: 1200px;
    margin: 40px auto;
    padding: 0 20px;
}

</style>
@endsection
