<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sasi – Formations et Archives')</title>

    <!-- 🔹 Meta description -->
    <meta name="description" content="Sasi est une plateforme de formation biblique et de développement personnel au Gabon. Découvrez nos formations, nos archives et nos programmes d’enseignement.">

    <!-- 🔹 Mots-clés -->
    <meta name="keywords" content="Sasi, formation biblique, école chrétienne, archives d’église, marketing digital, leadership spirituel, Gabon, ministère chrétien, formation en ligne">

    <!-- 🔹 Auteur -->
    <meta name="author" content="Sasi Church">

    <!-- 🔹 Open Graph -->
    <meta property="og:title" content="Sasi – Formations et Archives">
    <meta property="og:description" content="Découvrez les formations bibliques et archives du ministère Sasi.">
    <meta property="og:image" content="{{ asset('images/logo.png') }}">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:type" content="website">

    <!-- 🔹 Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('logo sasi.png') }}">

    <!-- 🔹 Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://kit.fontawesome.com/a980e88be8.js" crossorigin="anonymous"></script>

    <!-- 🔹 CSS & JS compilés par Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="style.css">

</head>

<body>

@php
    // Récupération du contenu dynamique de l'accueil
    $home = \App\Models\HomeContent::first();
@endphp

  
<!-- ========================= HEADER (RESPONSIVE FIX FINAL) ========================= -->
<header class="site-header">
  <div class="header-inner">
    <!-- LOGO (gauche) -->
   <div class="logo-area">
      <img src="img/SASI.png" alt="SASI Logo" class="logo">
    </div>

    <!-- menu-toggle + label (visuellement entre logo et contact, mais non réordonnés) -->
    <input type="checkbox" id="menu-toggle" class="menu-toggle" />
    <label for="menu-toggle" class="menu-icon" aria-hidden="true">☰</label>

    <!-- NAV (sera positionné en absolute pour ne pas déplacer logo/contact) -->
    <ul class="nav-links" role="menu" aria-hidden="true">
      <li role="none"><a role="menuitem" href="{{ url('/') }}">Accueil</a></li>
      <li role="none"><a role="menuitem" href="{{ url('/remabox') }}">Solution Remabox</a></li>
      <li role="none"><a role="menuitem" href="{{ url('/formation') }}">Formation</a></li>
      <li role="none"><a role="menuitem" href="{{ url('/actualites') }}">Actualités</a></li>
      <li role="none"><a role="menuitem" href="{{ url('/prestations') }}">Prestations</a></li>
      <li role="none"><a role="menuitem" href="{{ url('/contact') }}">Contact</a></li>
      <li role="none"><a role="menuitem" href="{{ url('/apropos') }}">À propos</a></li>
    </ul>

    <!-- BOUTON (droite) -->
    <div class="header-end">
      <a href="{{ route('contact.show') }}" class="contact-btn">
        <span>Nous contacter</span>
        <img src="{{ asset('img/click_collect.png') }}" alt="Icône contact">
      </a>
    </div>
  </div>
</header>

<!-- ========================= STYLE HEADER (RESPONSIVE FIX) ========================= -->
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

:root{
  --bg-start: #002b5b;
  --bg-end: #00b4ff;
  --accent-hover: #00e0ff;
}

/* Base header */
.site-header {
  background: linear-gradient(90deg, var(--bg-start), var(--bg-end));
  padding: 18px 6%;
  font-family: 'Poppins', sans-serif;
  position: relative;
  z-index: 1000;
  box-shadow: 0 4px 12px rgba(0,0,0,0.12);
}

/* Inner: flex with three stable zones (logo | space | contact) */
.header-inner {
  max-width: 1300px;
  margin: 0 auto;
  display: flex;
  align-items: center;
  gap: 20px;
  position: relative; /* for absolute menu positioning */
}

/* Logo (left) */
.logo-area {
  background: #fff;
  padding: 8px 14px;
  border-radius: 8px;
  flex: 0 0 auto;
  margin-right: 18px; /* espace entre logo et centre */
}
.logo {
  height: 66px;
  display: block;
  width: auto;
}

/* Menu icon (hidden desktop) */
.menu-toggle { display: none; }
.menu-icon {
  display: none;
  font-size: 26px;
  color: #fff;
  cursor: pointer;
  user-select: none;
  background: transparent;
  border: none;
  padding: 6px;
  margin-left: 8px;
}

/* Nav (desktop) - centered visually using flex:1 and justify center */
.nav-links {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  gap: 36px;
  align-items: center;
  justify-content: center;
  flex: 1 1 auto;
  z-index: 15;
}
.nav-links li a {
  color: #fff;
  text-decoration: none;
  font-weight: 600;
  font-size: 1.05rem;
  padding: 8px 6px;
  transition: color .18s ease, transform .18s ease;
}
.nav-links li a:hover {
  color: var(--accent-hover);
  transform: translateY(-2px);
}

/* Contact button (right) - reduced size and spaced from nav */
.header-end {
  flex: 0 0 auto;
  margin-left: 22px; /* espace entre nav et bouton */
}
.contact-btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: #fff;
  color: var(--bg-start);
  padding: 8px 12px; /* réduit */
  border-radius: 30px;
  font-weight: 600;
  font-size: 0.92rem;
  text-decoration: none;
  box-shadow: 0 6px 14px rgba(0,0,0,0.12);
  transition: transform .18s ease, background .18s ease, color .18s ease;
}
.contact-btn img { width: 20px; height: 20px; }
.contact-btn:hover { background: var(--bg-end); color: #fff; transform: translateY(-2px); }

/* ================= RESPONSIVE ================= */
@media (max-width: 1000px) {
  .menu-icon {
    display: block;
    order: 2;
    margin-left: 6px;
  }

  /* keep logo left */
  .logo-area { order: 1; }

  /* keep contact right */
  .header-end { order: 3; }

  /* Hide desktop nav - we will show the absolute overlay */
  .nav-links {
    display: none; /* hidden by default on mobile */
    position: absolute;
    top: calc(100% + 8px);
    left: 50%;
    transform: translateX(-50%);
    width: min(92%, 720px);
    background: linear-gradient(180deg, rgba(0,43,91,0.98), rgba(0,56,122,0.98));
    border-radius: 10px;
    padding: 18px 20px;
    flex-direction: column;
    gap: 12px;
    box-shadow: 0 18px 40px rgba(0,0,0,0.35);
    z-index: 999;
    align-items: center;
  }

  /* Show menu only when checkbox checked - uses general sibling to avoid relying on exact ordering */
  .menu-toggle:checked ~ .nav-links {
    display: flex;
  }

  /* larger tap targets but not too spaced */
  .nav-links li a {
    padding: 10px 12px;
    font-size: 1.03rem;
    width: 100%;
    text-align: center;
  }

  /* ensure header height and spacing are comfortable */
  .site-header { padding: 14px 5%; }
  .logo { height: 60px; }
  .contact-btn { padding: 7px 10px; font-size: 0.9rem; }
}

/* very small phones */
@media (max-width: 420px) {
  .nav-links { width: 96%; padding: 14px; gap: 10px; }
  .logo { height: 54px; }
  .contact-btn img { width: 18px; height: 18px; }
}
</style>


  
 
  <!-- ========================= SECTION HOME / SLIDER ========================= -->
  @if($home && $home->active)
  <section class="home">
    <div class="slider">
      <div class="slide"
           @if($home->image) 
              style="background-image: url('{{ asset('storage/'.$home->image) }}'); 
                     background-size: cover; 
                     background-position: center;"
           @endif>
        <div class="overlay">
          <h2>{{ $home->title ?? 'Simplifiez la gestion de vos archives' }}</h2>
          <p>{{ $home->content ?? 'Avec Remabox, protégez vos documents en toute sécurité' }}</p>
         <div class="buttons">
    <!-- Lien vers la page Remabox -->
    <a href="{{ route('remabox') }}" class="btn">En savoir plus</a>

    <!-- Lien vers la section contact sur la même page -->
    <a href="{{ route('contact.show') }}" class="btn btn-secondary">Nous contacter</a>

</div>

        </div>
      </div>
    </div>
  </section>
  @else
  <section class="home">
    <div class="slider">
      <div class="slide">
        <div class="overlay">
          <h2>Simplifiez la gestion de vos archives</h2>
          <p>Avec Remabox, protégez vos documents en toute sécurité</p>
          <div class="buttons">
            <a href="#about" class="btn">En savoir plus</a>
            <a href="#contact" class="btn btn-secondary">Nous contacter</a>
          </div>
        </div>
      </div>
    </div>
    <!-- Indicateurs du slider -->
<div class="slider-indicators">
  <span class="active"></span>
  <span></span>
  <span></span>
  <span></span>
</div>

  </section>
  @endif


  <!-- ========================= SECTION PRESENTATION ========================= -->
  <section class="presentation">
        <h1>Présentation de SASI</h1>
        <p>
            Crée en 2020 sur les fondations de SASI Gabon (2005), SASI est une entreprise gabonaise spécialisée 
            dans la mise en place de Systèmes d’Information Documentaire (SID). Nous accompagnons les organisations 
            publiques, privées et internationales dans la gestion, la conservation et la sécurisation de leurs 
            documents, qu’ils soient physiques ou numériques.
        </p>

        <div class="button-container">
             <a href="#plus-dinfos" class="cta-link">En savoir plus</a>
        </div>
  </section>

  <!-- ========================= REMABOX ========================= -->
<section class="remabox">
  <div class="remabox-content">
    <h2>Remabox – Votre solution complète pour la gestion documentaire</h2>
    <p>
      Remabox est la solution intégrée qui révolutionne la gestion de vos archives, qu’elles soient physiques ou numériques. 
      Grâce à Remabox, vous pouvez sécuriser vos documents, organiser vos dossiers, automatiser le classement et retrouver 
      vos informations en quelques clics. Conçue pour les entreprises et organisations de toutes tailles, Remabox assure la 
      conformité aux normes de sécurité et facilite le travail quotidien de vos équipes. Gagnez du temps, réduisez les risques 
      de perte ou d’erreur, et centralisez vos données dans un environnement fiable et moderne.
    </p>
     <a href="{{ route('remabox') }}" class="cta-link">En savoir plus</a>

  </div>
  <div class="remabox-image">
    <img src="img/Remabox.png" alt="Interface Remabox">
  </div>
</section>


  <!-- ========================= SECTION SERVICES ========================= -->
  <section class="services">
    <h1>Nos Prestations</h1>
    <p>Découvrez les services de SASI</p>

    <div class="services-list">
        <!-- Formation -->
        <div class="box">
            <img src="img/image5.jpg" alt="Formations">
            <h3>Études & Conseils </h3>
            <p class="desc">SASI propose des formations spécialisées qui combinent théorie et pratique pour développer vos compétences professionnelles.</p>
        </div>

        <!-- Traitements physiques -->
        <div class="box">
            <img src="img/image6.jpg" alt="Traitements physiques">
            <h3>Traitement physique</h3>
            <p class="desc">Nous assurons un traitement physique fiable, précis et conforme aux normes de qualité pour vos archives.</p>
        </div>

        <!-- Traitements numériques -->
        <div class="box">
            <img src="img/image7.jpg" alt="Traitements numériques">
            <h3>Traitement  numérique</h3>
            <p class="desc">Optimisez vos données grâce à nos solutions numériques innovantes et performantes pour un archivage sécurisé.</p>
        </div>

        <!-- Études et conseils -->
        <div class="box">
            <img src="img/image8.jpg" alt="Études et conseils">
            <h3> Formations</h3>
            <p class="desc">Bénéficiez de notre expertise pour vos projets grâce à des études approfondies et des conseils adaptés.</p>
        </div>
    </div>
  </section>
<!-- ========================= FOOTER ========================= -->
<footer>
  <div class="footer-container">

    <!-- Section : Références -->
    <div class="footer-section">
      <h3>Nos Références</h3>
      <div class="footer-logos">
        <img src="{{ asset('img/laborex logo.jpeg') }}" alt="Laborex">
        <img src="{{ asset('img/logo-BDFIBank.png') }}" alt="BGFIBank">
        <img src="{{ asset('img/logo-SCGRe.jpg') }}" alt="SCGRe">
        <img src="{{ asset('img/LOGO-SEEG-AA-17.jpg') }}" alt="SEEG">
        <img src="{{ asset('img/perenco logo.jpg') }}" alt="Perenco">
        <img src="{{ asset('img/SNI logo.webp') }}" alt="SNI">
        <img src="{{ asset('img/TotalEnergies logo.png') }}" alt="TotalEnergies">
        <img src="{{ asset('img/union gabonaise de banque logo webp') }}" alt="UGB">
        <img src="{{ asset('img/aninf logo.webp') }}" alt="ANINF">
        <img src="{{ asset('img/caistab logo.png') }}" alt="Caistab">
        <img src="{{ asset('img/ecobank logo.png') }}" alt="Ecobank">
        <img src="{{ asset('img/gabon-oil-logo.jpg') }}" alt="Gabon Oil">
      </div>
    </div>

    <!-- Section : Contact rapide -->
    <div class="footer-section">
      <h3>Contact rapide</h3>
      <p><i class="fas fa-phone"></i> +241 01 23 45 67</p>
      <p><i class="fas fa-envelope"></i> contact@sasi.com</p>
      <p><i class="fas fa-map-marker-alt"></i> Libreville, Gabon</p>
    </div>

    <!-- Section : Liens utiles -->
    <div class="footer-section">
      <h3>Liens utiles</h3>
      <ul class="footer-links">
        <li><a href="{{ url('/') }}">Accueil</a></li>
        <li><a href="{{ url('/remabox') }}">Solution REMABOX</a></li>
        <li><a href="{{ url('/prestations') }}">Prestations</a></li>
        <li><a href="{{ url('/formation') }}">Formations</a></li>
        <li><a href="{{ url('/contact') }}">Contact</a></li>
      </ul>
    </div>

    <!-- Section : Connexion admin -->
    <div class="footer-section">
      <h3>Espace Administrateur</h3>
      <a href="{{ url('/admin/dashboard') }}" class="admin-login-btn">
        <i class="fas fa-user-shield"></i> Se connecter
      </a>
    </div>

    <!-- Section : Localisation (optionnelle mais classe) -->
    <div class="footer-section">
  <h3>Nous trouver</h3>
  <iframe
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3976.799317113204!2d9.4513!3d0.3901!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x108b4caa7b7b7f1b%3A0xfed55e5ef15cb37d!2sLibreville%2C%20Gabon!5e0!3m2!1sfr!2sga!4v1709566000000!5m2!1sfr!2sga"
    width="100%"
    height="150"
    style="border:0; border-radius:10px;"
    allowfullscreen=""
    loading="lazy"
    referrerpolicy="no-referrer-when-downgrade">
  </iframe>
</div>

  </div>

  <div class="footer-line"></div>

  <!-- Bande inférieure -->
  <div class="footer-bottom">
    <p>&copy; 2025 SASI. Tous droits réservés.</p>
    <p class="footer-legal">
      <a href="{{ url('/mentions-legales') }}">Mentions légales</a> | 
      <a href="{{ url('/politique-confidentialite') }}">Politique de confidentialité</a>
    </p>
    <p class="scroll-top" onclick="window.scrollTo({top:0, behavior:'smooth'})">↑ Retour en haut</p>
  </div>
</footer>

<!-- ==== STYLE ==== -->
<style>
footer {
  background: #0a0f25;
  color: white;
  padding: 50px 8% 20px;
  font-family: var(--font-family, 'Arial');
}

.footer-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 30px;
}

.footer-section h3 {
  color: #00b4ff;
  margin-bottom: 15px;
  font-size: 1.1rem;
}

.footer-logos {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(80px, 1fr));
  gap: 10px;
  align-items: center;
}

.footer-logos img {
  max-width: 80px;
  max-height: 40px;
  object-fit: contain;
  filter: grayscale(100%);
  opacity: 0.9;
  transition: all 0.3s ease;
}

.footer-logos img:hover {
  filter: grayscale(0%);
  opacity: 1;
}

.footer-links {
  list-style: none;
  padding: 0;
}

.footer-links li {
  margin-bottom: 8px;
}

.footer-links a {
  color: #ccc;
  text-decoration: none;
  transition: color 0.3s;
}

.footer-links a:hover {
  color: #00b4ff;
}

.footer-line {
  border-top: 1px solid rgba(255, 255, 255, 0.2);
  margin: 40px 0 20px;
}

.footer-bottom {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  align-items: center;
  gap: 10px;
  font-size: 0.9rem;
  color: #ddd;
}

.footer-bottom a {
  color: #ddd;
  text-decoration: none;
  margin: 0 4px;
}

.footer-bottom a:hover {
  color: #00b4ff;
}

.scroll-top {
  cursor: pointer;
  text-decoration: underline;
  font-weight: 500;
}

.scroll-top:hover {
  color: #00b4ff;
}

.admin-login-btn {
  display: inline-block;
  background: #00b4ff;
  padding: 8px 15px;
  border-radius: 8px;
  color: white;
  text-decoration: none;
  transition: background 0.3s ease;
}

.admin-login-btn:hover {
  background: #008fd6;
}
</style>


</body>
</html>
