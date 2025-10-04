@extends('layouts.app')

@section('title', 'Paiement réussi')

@section('content')
<style>
    .success-container {
        max-width: 600px;
        margin: 80px auto;
        background: #fff;
        border-radius: 16px;
        padding: 40px;
        text-align: center;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    }

    .success-icon {
        font-size: 60px;
        color: #10b981; /* أخضر */
        margin-bottom: 20px;
    }

    .success-title {
        font-size: 2rem;
        font-weight: 800;
        color: #18306c;
        margin-bottom: 10px;
    }

    .success-text {
        color: #374151;
        font-size: 1.1rem;
        margin-bottom: 30px;
    }

    .btn-back {
        background-color: #18306c;
        color: white;
        padding: 14px 28px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        transition: background 0.3s;
    }
    .btn-back:hover {
        background-color: #0f1d3c;
    }
</style>

<div class="success-container">
    <div class="success-icon">
        <i class="fas fa-check-circle"></i>
    </div>
    <h2 class="success-title">Paiement réussi</h2>
    <p class="success-text">Votre commande <strong>#{{ $commande->id }}</strong> a été payée avec succès.</p>
    <a href="{{ route('commandes.index') }}" class="btn-back">
        <i class="fas fa-arrow-left"></i> Retour à mes commandes
    </a>
</div>
@endsection
