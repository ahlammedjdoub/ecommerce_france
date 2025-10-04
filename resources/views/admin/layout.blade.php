@extends('layouts.app')

@section('title', 'Dashboard - France Équipements CHR')

@section('content')
<div class="dashboard-grid">

    <a href="{{ route('admin.produits.index') }}" class="dashboard-card">
        <div class="card-icon bg-indigo">
            <i class="fas fa-box"></i>
        </div>
        <h3>Produits</h3>
        <p>{{ $totalProduits ?? 50 }}</p>
    </a>

    <a href="{{ route('admin.categories.index') }}" class="dashboard-card">
        <div class="card-icon bg-green">
            <i class="fas fa-layer-group"></i>
        </div>
        <h3>Catégories</h3>
        <p>{{ $totalCategories ?? 50 }}</p>
    </a>

    <a href="{{ route('admin.utilisateurs.index') }}" class="dashboard-card">
        <div class="card-icon bg-yellow">
            <i class="fas fa-users"></i>
        </div>
        <h3>Utilisateurs</h3>
        <p>{{ $totalUtilisateurs ?? 50 }}</p>
    </a>

    <a href="{{ route('admin.commandes.index') }}" class="dashboard-card">
        <div class="card-icon bg-red">
            <i class="fas fa-shopping-cart"></i>
        </div>
        <h3>Commandes</h3>
        <p>{{ $totalCommandes ?? 50 }}</p>
    </a>

</div>

<style>
/* Grid layout */
.dashboard-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.5rem;
    margin-top: 1.5rem;
    margin-bottom: 1.5rem;
}

@media (min-width: 640px) {
    .dashboard-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
@media (min-width: 1024px) {
    .dashboard-grid {
        grid-template-columns: repeat(4, 1fr);
    }
}

/* Card styling */
.dashboard-card {
    background: #fff;
    border-radius: 12px;
    padding: 24px;
    text-align: center;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    text-decoration: none;
    color: inherit;
    transition: box-shadow 0.2s ease-in-out;
}
.dashboard-card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.dashboard-card h3 {
    font-size: 18px;
    font-weight: 600;
    color: #333;
    margin: 12px 0 4px;
}
.dashboard-card p {
    font-size: 22px;
    font-weight: 700;
    color: #111;
    margin: 0;
}

/* Icon container */
.card-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 12px;
    border-radius: 50%;
    margin-bottom: 12px;
    font-size: 24px;
}

/* Colors */
.bg-indigo { background: #e0e7ff; color: #4f46e5; }
.bg-green  { background: #dcfce7; color: #16a34a; }
.bg-yellow { background: #fef9c3; color: #ca8a04; }
.bg-red    { background: #fee2e2; color: #dc2626; }
</style>
@endsection
