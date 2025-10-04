<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'France Équipements CHR')</title>
      <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

  <link rel="stylesheet" href="{{ asset('build/assets/style.css') }}">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

  <style>
    /* Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: Arial, sans-serif;
      line-height: 1.6;
      color: #333;
    }

    /* ---------------- HEADER ---------------- */
    header {
      background: #fff;
      border-bottom: 1px solid #ddd;
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 15px;
    }

    .header-content {
      display: flex;
      justify-content: space-between;
      align-items: center;
     }

    .logo img {
      width: 100px;
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 20px;
    }

    nav a,
    button {
      text-decoration: none;
      color: #333;
      font-weight: 500;
      transition: color 0.3s ease;
      background: none;
      border: none;
      cursor: pointer;
      font-size: 16px;
    }

    nav a:hover,
    button:hover {
      color: #d32f2f;
    }

    /* Hamburger button */
    .menu-toggle {
      display: none;
      font-size: 22px;
      cursor: pointer;
      background: none;
      border: none;
    }

     footer {
      background: #18306c;
      color: #fff;
      padding: 40px 15px;
      margin-top: 40px;
    }

    .footer-content {
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 30px;
    }

    .footer-section {
      flex: 1 1 250px;
    }

    .footer-section h4 {
      margin-bottom: 15px;
      font-size: 18px;
      border-bottom: 2px solid #d32f2f;
      display: inline-block;
      padding-bottom: 5px;
    }

    .footer-section p,
    .footer-section a {
      font-size: 14px;
      color: #ddd;
      margin-bottom: 8px;
      display: block;
      text-decoration: none;
    }

    .footer-section a:hover {
      color: #fff;
    }

    .footer-bottom {
      text-align: center;
      margin-top: 30px;
      font-size: 14px;
      color: #aaa;
    }

    /* ---------------- RESPONSIVE ---------------- */
    @media (max-width: 768px) {
      .header-content {
        flex-wrap: wrap;
      }

      nav {
        width: 100%;
        display: none;
        flex-direction: column;
        margin-top: 10px;
      }

      nav ul {
        flex-direction: column;
        gap: 10px;
      }

      nav.active {
        display: flex;
      }

      .menu-toggle {
        display: block;
        color: #333;
      }

      .footer-content {
        flex-direction: column;
      }
    }


.cart-link {
  position: relative;
  display: inline-flex;
  align-items: center;
  gap: 6px;
}

.cart-counter {
  display: inline-block;
  min-width: 22px;
  padding: 2px 6px;
  font-size: 12px;
  font-weight: bold;
  color: #fff;
  background: #d32f2f;
  border: 2px solid #fff;   /* border to make it clean */
  border-radius: 999px;     /* full circle */
  text-align: center;
  line-height: 1.2;
}

  </style>
</head>
<body>

  <!-- HEADER -->
  <header>
    <div class="container">
      <div class="header-content">
        <div class="logo">
          <img src="{{ asset('images/logo.png') }}" alt="Conseil Expert">
        </div>

        <button class="menu-toggle" onclick="toggleMenu()">
          <i class="fa fa-bars"></i>
        </button>

        <nav id="nav-menu">
          <ul>
            <li><a href="{{ url('/') }}">Accueil</a></li>
            <li><a href="{{ url('/catalogue') }}">Catalogue</a></li>
            <li>
  <a href="{{ url('/panier') }}" class="cart-link">
    Panier
    @php
      $totalItems = session('panier') ? array_sum(array_column(session('panier'), 'quantite')) : 0;
    @endphp
    @if($totalItems > 0)
      <span class="cart-counter">{{ $totalItems }}</span>
    @endif
  </a>
</li>

@auth
        <li>
    <a href="{{ url('/commandes') }}">
        Commandes
        @if($commandCount > 0)
            <span class="cart-counter">{{ $commandCount }}</span>
        @endif
    </a>
</li>
@endauth




            @if(Auth::check() && Auth::user()->role === 'administrateur')
              <li><a href="{{ url('/admin/index') }}">Dashboard</a></li>
            @endif
            @auth
              <li>
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit">Déconnexion</button>
                </form>
              </li>
            @else
              <li><a href="{{ url('/connexion') }}">Connexion</a></li>
              <li><a href="{{ url('/inscription') }}">Inscription</a></li>
            @endauth
          </ul>
        </nav>
      </div>
    </div>
  </header>

  <!-- MAIN CONTENT -->
  <main class="container">
    @yield('content')
  </main>

  <!-- FOOTER -->
  <footer>
    <div class="container">
      <div class="footer-content">
        <div class="footer-section">
          <h4>Contact</h4>
          <p>📍 41 RUE DE VERDUN<br>69100 VILLEURBANNE, FRANCE</p>
          <p>📞 04 22 91 53 25</p>
          <p>📱 07 66 53 98 04</p>
          <p>✉️ contact@france-equipements-chr.fr</p>
        </div>
        <div class="footer-section">
          <h4>À Propos</h4>
          <p>France Équipements CHR est votre spécialiste en matériel de restauration professionnelle depuis juin 2024.</p>
          <p>Nous accompagnons les professionnels CHR dans leurs projets d'équipement avec expertise et passion.</p>
        </div>
        <div class="footer-section">
          <h4>Services</h4>
          <p>Conseil personnalisé</p>
          <p>Installation</p>
          <p>Maintenance</p>
          <p>Livraison France entière</p>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2024 France Équipements CHR. Tous droits réservés.</p>
      </div>
    </div>
  </footer>

  <script>
    function toggleMenu() {
      document.getElementById("nav-menu").classList.toggle("active");
    }
  </script>

</body>
</html>
