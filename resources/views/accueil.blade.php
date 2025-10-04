@extends('layouts.app')

@section('title', 'Accueil - France Équipements CHR')

@section('content')

<!-- Hero -->
<section class="hero">
    <div class="container">
        <h2 style="color: white;">Expert en Équipements Professionnels CHR</h2>
        <p  style="color: white;" >
            Votre partenaire de confiance pour l'achat de matériel de restauration professionnel.
            Nous mettons notre expertise au service des professionnels des cafés, hôtels et restaurants.
        </p>
     
    </div>
</section>

<!-- About -->
<section class="about">
    <div class="container">
        <div class="about-content">
            <div class="about-text">
                <h3>Notre Histoire</h3>
                <p>
                    France Équipements CHR est votre partenaire de confiance pour l'achat de matériel de restauration professionnel.
                    Basés à Villeurbanne, nous mettons depuis juin 2024 notre expertise au service des professionnels des cafés,
                    hôtels et restaurants, mais aussi des particuliers passionnés de cuisine.
                </p>
                <p>
                    Notre mission est simple : vous fournir l'équipement que vous méritez, en vous accompagnant avec des conseils
                    adaptés, un service personnalisé et une sélection rigoureuse de produits professionnels.
                </p>
                <p>
                    Notre équipe, composée de professionnels issus du secteur CHR, connaît parfaitement les exigences du métier et
                    saura vous guider dans le choix du matériel adapté à votre activité.
                </p>
            </div>
            <div class="about-image">
                <img src="{{ asset('images/cuisine.png') }}" alt="Conseil Expert">
            </div>
        </div>
    </div>
</section>

<!-- Services -->
<section class="services">
    <div class="container">
        <h3 class="section-title">Nos Services</h3>
        <div class="services-grid">
            <div class="service-card">
                <div class="service-image">
                    <img src="{{ asset('images/service_1.png') }}" alt="Conseil Expert">
                </div>
                <h4>Conseil Expert</h4>
                <p>Notre équipe d'experts vous accompagne dans la sélection d'équipements adaptés à vos besoins spécifiques et votre budget.</p>
            </div>

            <div class="service-card">
                <div class="service-image">
                    <img src="{{ asset('images/service_2.webp') }}" alt="Installation & Maintenance">
                </div>
                <h4>Installation & Maintenance</h4>
                <p>Nous assurons l'installation de votre matériel et proposons des services de maintenance pour garantir sa longévité.</p>
            </div>

            <div class="service-card">
                <div class="service-image">
                    <img src="{{ asset('images/service_3.jpeg') }}" alt="Livraison & Garantie">
                </div>
                <h4>Livraison & Garantie</h4>
                <p>Bénéficiez d'une garantie de 1 an sur l'ensemble de nos équipements. Nos livraisons sont rapides, suivies et sécurisées partout en France.</p>
            </div>
        </div>
    </div>
</section>

<!-- Products -->
<section class="products">
    <div class="container">
        <h3 class="section-title"><i class="fas fa-store"></i> Nos Produits</h3>
        <div class="products-grid">
            @foreach($produits as $produit)
                <div class="product-card">
                    <div class="product-image">
                        <img src="{{ $produit->image ? asset('storage/'.$produit->image) : asset('images/default.png') }}" alt="{{ $produit->titre }}">
                    </div>
                    <div class="product-info">
                        <h4 style="text-align: start;">{{ $produit->titre }}</h4>
                        <p style="text-align: start;" class="price">{{ number_format($produit->prix, 2) }} €</p>
                    </div>
                    <div class="product-actions">
                        <form action="{{ route('panier.ajouter', $produit->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-cart-plus"></i> Ajouter
                            </button>
                        </form>
                        <form action="{{ route('commandes.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="produit_id" value="{{ $produit->id }}">
                            <input type="hidden" name="quantite" value="1">
                            <button type="submit" class="btn btn-secondary">
                                <i class="fas fa-bolt"></i> Commander
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection

<style>
/* General */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}
.section-title {
    font-size: 28px;
    font-weight: bold;
    color: #18306c;
    text-align: center;
    margin-bottom: 40px;
}

/* Hero */
.hero {
    background: #18306c; /* Dark background for contrast */
    padding: 80px 20px;
    text-align: center;
    color: white;
}
.hero h2 {
    font-size: 32px;
    margin-bottom: 20px;
}
.hero p {
    font-size: 16px;
    margin-bottom: 30px;
}
.cta-button {
    display: inline-block;
    padding: 12px 25px;
    background: #dd4738;
    color: white;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    transition: background 0.3s;
}
.cta-button:hover {
    background: #b73729;
}

/* About */
.about {
    padding: 80px 20px;
}
.about-content {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    align-items: center;
}
.about-text {
    flex: 1;
    color: #333;
}
.about-text h3 {
    font-size: 24px;
    margin-bottom: 15px;
    color: #18306c;
}
.about-image {
    flex: 1;
    text-align: center;
}
.about-image img {
    max-width: 100%;
    border-radius: 12px;
}

/* Services */
.services {
    background: #f8f9fa;
    padding: 80px 20px;
}
.services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
}
.service-card {
    background: #fff;
    border-radius: 12px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s, box-shadow 0.3s;
}
.service-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}
.service-image img {
    max-height: 180px;
    width: 100%;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 15px;
}
.service-card h4 {
    font-size: 20px;
    margin-bottom: 10px;
    color: #18306c;
}
.service-card p {
    color: #666;
    font-size: 14px;
}

/* Products */
.products {
    padding: 80px 20px;
    background: #f8f9fa;
}
.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
}
.product-card {
    background: #fff;
    border-radius: 12px;
    padding: 20px;
    display: flex;
    flex-direction: column;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s, box-shadow 0.3s;
}
.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}
.product-image img {
    max-height: 150px;
    object-fit: contain;
    margin-bottom: 15px;
}
.product-info h4 {
    font-size: 18px;
    color: #333;
    margin-bottom: 10px;
}
.product-info p {
    font-size: 14px;
    color: #555;
    margin-bottom: 10px;
}
.product-info .price {
    font-size: 16px;
    font-weight: bold;
    color: #dd4738;
    margin-top: auto;
}
.product-actions {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-top: auto;
    flex-direction: row;
}

.btn {
    flex: 1;
    max-width: 140px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px;
    border: none;
    border-radius: 8px;
    color: white;
    cursor: pointer;
    transition: background 0.3s;
    font-size: 14px;
    text-align: center;
}


.btn i {
    margin-right: 5px;
}
.btn-primary {
    background: #18306c;
}
.btn-primary:hover {
    background: #0f1d3c;
}
.btn-secondary {
    background: #dd4738;
}
.btn-secondary:hover {
    background: #b73729;
}

/* ✅ Responsive Fixes */
@media (max-width: 992px) {
    .hero h2 {
        font-size: 26px;
    }
    .hero p {
        font-size: 14px;
    }
    .product-actions {
        flex-direction: row;
    }
}

@media (max-width: 768px) {
    .about-content {
        flex-direction: column;
        text-align: center;
    }
    .hero {
        padding: 60px 15px;
    }
}

@media (max-width: 576px) {
    .hero h2 {
        font-size: 22px;
    }
    .hero p {
        font-size: 13px;
    }
    .cta-button {
        padding: 10px 20px;
        font-size: 14px;
    }
}


</style>
