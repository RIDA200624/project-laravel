<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title')</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html, body {
      height: 100%;
      font-family: 'Arial', sans-serif;
      background: #f5f6fa;
      color: #333;
    }

    body {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* Navigation */
    nav {
      background: #fff;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px 20px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
      position: sticky;
      top: 0;
      z-index: 100;
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 10px;
      cursor: pointer;
    }

    .logo img {
      width: 50px;
      height: 50px;
      object-fit: cover;
    }

    .logo span {
      font-size: 1.2rem;
      font-weight: bold;
      color: #0c87df;
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 20px;
    }

    nav ul li a {
      text-decoration: none;
      color: #333;
      padding: 5px 12px;
      border-radius: 5px;
      transition: 0.3s;
    }

    nav ul li a:hover {
      background: #f0f0f0;
      color: #0c87df;
    }

    .btn-contact {
      background: #0c87df;
      color: #fff;
      padding: 6px 16px;
      border-radius: 5px;
      font-weight: bold;
      transition: 0.3s;
    }

    .btn-contact:hover {
      background: #0d6efd;
      color: white;
    }

    #menu-toggle {
      display: none;
    }

    label[for="menu-toggle"] {
      display: none;
      font-size: 2rem;
      cursor: pointer;
    }

    /* Main content */
    main {
      flex: 1;
      max-width: 1200px;
      margin: 20px auto;
      width: 95%;
    }

    /* Footer */
    footer {
      background: #1a1a2e;
      color: #fff;
      padding: 40px 20px 20px 20px;
      font-size: 0.95rem;
    }

    .footer-container {
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 20px;
      max-width: 1200px;
      margin: auto;
    }

    .footer-container > div {
      flex: 1;
      min-width: 200px;
    }

    .footer h3, .footer h4 {
      margin-bottom: 15px;
      color: #f0f0f0;
    }

    .footer p, .footer a {
      color: #ccc;
      text-decoration: none;
      margin-bottom: 10px;
      display: block;
      line-height: 1.6;
    }

    .footer a:hover {
      color: #0c87df;
    }

    .footer-links ul {
      list-style: none;
      padding: 0;
    }

    .footer-links li {
      margin-bottom: 8px;
    }

    .footer-bottom {
      text-align: center;
      margin-top: 30px;
      padding-top: 15px;
      border-top: 1px solid rgba(255,255,255,0.2);
      font-size: 0.85rem;
      color: #ccc;
    }

    /* Responsive */
    @media (max-width: 768px) {
      nav ul {
        position: absolute;
        top: 70px;
        right: 0;
        background: #0d6efd;
        flex-direction: column;
        width: 200px;
        display: none;
        border-radius: 5px;
        padding: 10px 0;
      }

      nav ul li a {
        color: #fff;
      }

      #menu-toggle:checked + ul {
        display: flex;
      }

      label[for="menu-toggle"] {
        display: block;
      }

      .footer-container {
        flex-direction: column;
        text-align: center;
      }

      .footer-links li {
        margin-bottom: 6px;
      }
    }
  </style>
</head>
<body>
  <nav>
    <div class="logo">
      <img src="{{ asset('images/image.png') }}" alt="Logo">
      <span>{{ $settings->site_name ?? config('app.name') }}</span>
    </div>

    <input type="checkbox" id="menu-toggle">
    <label for="menu-toggle">☰</label>

    <ul>
      <li><a href="{{route('index')}}">Accueil</a></li>
      <li><a href="{{route('login')}}">Login</a></li>
      <li><a href="{{ route('about') }}">À propos</a></li>
      <li><a href="{{ route('service') }}" class="btn-contact">Service</a></li>
    </ul>
  </nav>

  <main>
    @yield('content')
  </main>

  <footer class="footer">
    <div class="footer-container">
      <div class="footer-about">
        <h4>Notre Site</h4>
        <p>Centralisez la gestion des stagiaires, suivez leurs tâches et visualisez leurs progrès facilement.</p>
      </div>

      <div class="footer-links">
        <h4>Liens rapides</h4>
        <ul>
          <li><a href="{{route('index')}}">Accueil</a></li>
          <li><a href="{{ route('login') }}">Login</a></li>
          <li><a href="{{ route('about') }}">À propos</a></li>
          <li><a href="{{ route('service') }}">Service</a></li>
        </ul>
      </div>

      <div class="footer-contact">
        <h4>Contact</h4>
        <p>Email: {{ $settings->site_email ?? config('mail.from.address') }}</p>
        <p>Téléphone: +212 772124070</p>
      </div>
    </div>

    <div class="footer-bottom">
      &copy; 2025 {{ $settings->site_name ?? config('app.name') }}. Tous droits réservés.
    </div>
  </footer>
</body>
</html>
