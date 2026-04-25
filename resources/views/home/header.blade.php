<style>
    /* --- NAVBAR --- */
    .custom-navbar {
        background-color: #121417 !important; /* Couleur exacte de ton admin */
        border-bottom: 1px solid #2d3136;
        padding: 15px 0;
        transition: all 0.3s ease;
    }

    .custom-navbar.affix {
        padding: 8px 0;
        background-color: #1c1f23 !important; /* Un peu plus clair au scroll */
    }

    /* Logo et Texte Brand */
    .navbar-brand {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .brand-img {
        width: 35px;
        height: auto;
        margin-bottom: 3px;
    }

    .brand-txt {
        color: #ff4d7e !important;
        font-weight: 800;
        text-transform: uppercase;
        font-size: 1rem;
        letter-spacing: 1px;
    }

    /* Liens */
    .nav-link {
        color: #e9ecef !important;
        font-weight: 500 !important;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
    }

    .nav-link:hover {
        color: #ff4d7e !important;
    }

    /* Bouton d'action Rose */
    .btn-coco-nav {
        background-color: #ff4d7e !important;
        border: none !important;
        color: white !important;
        font-weight: 700;
        border-radius: 4px !important; /* Carré arrondi plus pro que rond */
        padding: 6px 10px !important;
        text-transform: uppercase;
        font-size: 0.75rem;
        margin-right: 15px !important;
    }

    /* --- HEADER (HERO) SANS IMAGE --- */
    .header {
        background-color: #121417; /* Fond sombre uni et propre */
        height: 70vh; /* Moins haut pour un look plus moderne */
        display: flex;
        align-items: center;
        justify-content: center;
        border-bottom: 1px solid #2d3136;
    }

    .header h1 {
        color: #ffffff;
        font-size: 4rem;
        font-weight: 900;
        letter-spacing: -1px;
        margin-bottom: 10px;
    }

    .header h2 {
        color: #ff4d7e;
        font-weight: 400;
        font-size: 1.5rem;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 40px;
    }

    .btn-hero {
        background-color: transparent !important;
        border: 2px solid #ff4d7e !important; /* Bouton contour plus élégant */
        color: #ff4d7e !important;
        padding: 12px 35px !important;
        font-weight: 700 !important;
        text-transform: uppercase;
        transition: 0.3s;
    }

    .btn-hero:hover {
        background-color: #ff4d7e !important;
        color: white !important;
    }
</style>
<link rel="shortcut icon" href="public/assets/imgs/favi.png">
<nav class="custom-navbar navbar navbar-expand-lg navbar-dark fixed-top" data-spy="affix" data-offset-top="10">
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent">
        <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" href="{{url('/')}}">Accueil</a></li>
            <li class="nav-item"><a class="nav-link" href="#about">À Propos</a></li>
            <li class="nav-item"><a class="nav-link" href="#gallary">Galerie</a></li>
            <li class="nav-item"><a class="nav-link" href="#book-table">Réservation</a></li>
        </ul>

        <a class="navbar-brand m-auto" href="{{url('/')}}">
            <img src="assets/imgs/logo.svg" class="brand-img" alt="Logo">
            <span class="brand-txt">Coco Perla</span>
        </a>

        <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" href="#blog">La Carte</a></li>
            @if (Route::has('login'))
                @auth
                    <li class="nav-item"><a class="nav-link" href="{{url('my_cart')}}">Panier</a></li>
                    <form action="{{ route('logout') }}" method="POST" class="ml-lg-3">
                        @csrf
                        <input class="btn btn-coco-nav" type="submit" value="Déconnexion">
                    </form>   
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Connexion</a></li>
                    <li class="nav-item"><a class="btn btn-coco-nav ml-lg-3" href="{{ route('register') }}">S'inscrire</a></li>
                @endauth
            @endif
        </ul>
    </div>
</nav>

<header id="home" class="header">
    <div class="text-center">
        <h1 class="display-3">COCO PERLA</h1>
        <h2 class="mb-5">La Référence du Goût</h2>
        <a class="btn btn-lg btn-hero" href="#gallary">Explorer la Galerie</a>
    </div>
</header>