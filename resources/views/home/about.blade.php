<style>
    /* Section À Propos - Thème Sombre */
    #about {
        background-color: #121417; /* Fond identique au Dashboard */
        color: #e9ecef;
        border-bottom: 1px solid #2d3136;
    }

    /* Styling du titre avec l'accent Rose Coco */
    #about h2 {
        color: #ff4d7e;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 2px;
        position: relative;
    }

    #about h2::after {
        content: '';
        display: block;
        width: 50px;
        height: 3px;
        background: #ff4d7e;
        margin-top: 10px;
    }

    /* Texte et mise en forme */
    #about p {
        color: #a0aec0; /* Gris doux pour la lecture */
        line-height: 1.8;
        font-size: 1.05rem;
    }

    #about strong, #about b {
        color: #ffffff;
        font-weight: 600;
    }

    /* Mise en avant de la mission */
    .mission-text {
        border-left: 3px solid #ff4d7e;
        padding-left: 20px;
        font-style: italic;
        margin: 30px 0;
        color: #e9ecef !important;
    }

    /* Image de fond (si applicable via CSS externe) */
    .has-img-bg {
        background-color: #1c1f23; /* Fallback sombre */
        min-height: 400px;
        /* Assure-toi que ton image a un filtre sombre si nécessaire */
        filter: grayscale(20%) brightness(80%);
    }
</style>

<div id="about" class="container-fluid wow fadeIn" data-wow-duration="1.5s">
    <div class="row">
        <div class="col-lg-6 has-img-bg">
            </div>
        <div class="col-lg-6">
            <div class="row justify-content-center">
                <div class="col-sm-8 py-5 my-5">
                    <h2 class="mb-4">À Propos de Nous</h2>
                    
                    <p>Bienvenue chez <strong>Coco Perla</strong>, un restaurant né d'une passion pour les saveurs authentiques et l'hospitalité chaleureuse. Situés au cœur d'Agadir, nous créons des expériences culinaires mémorables pour nos convives depuis notre tout premier jour. Notre cuisine fusionne recettes traditionnelles et techniques culinaires modernes pour vous offrir des plats à la fois réconfortants et raffinés.<br><br>
                    
                    Chez Coco Perla, nous pensons qu'un excellent repas est bien plus que de la nourriture — c'est un moment de partage avec ceux que vous aimez. Chaque plat que nous servons est préparé avec les ingrédients locaux les plus frais, soigneusement sélectionnés pour garantir qualité et saveur à chaque bouchée.</p>

                    <p class="mission-text"><b>Notre mission est simple : faire de chaque visite une expérience vraiment spéciale, que vous nous rejoigniez pour un déjeuner décontracté ou une célébration festive.</b></p>

                    <p>Notre équipe dévouée travaille avec passion chaque jour pour s'assurer que vous quittiez notre établissement avec le sourire. De notre atmosphère accueillante à notre menu méticuleusement élaboré, tout chez Coco Perla est conçu en pensant à vous. Nous avons hâte de partager notre amour de la bonne cuisine avec vous — venez en tant qu'invité, repartez comme un membre de la famille.</p>
                </div>
            </div>
        </div>
    </div>
</div>