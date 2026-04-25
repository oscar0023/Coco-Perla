<style>
    /* Section Témoignages */
    #testmonial {
        background-color: #121417 !important; /* Même fond que l'admin */
        padding: 80px 0;
        border-top: 1px solid #2d3136;
    }

    .section-title {
        color: #ffffff;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        position: relative;
        padding-bottom: 15px;
    }

    /* Petite barre rose sous le titre */
    .section-title::after {
        content: '';
        background: #ff4d7e;
        height: 3px;
        width: 50px;
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
    }

    /* Cartes d'avis */
    .testmonial-card {
        background-color: #1c1f23 !important; /* Gris très foncé */
        border: 1px solid #2d3136 !important;
        border-radius: 12px;
        padding: 30px;
        height: 100%;
        transition: 0.4s ease;
    }

    .testmonial-card:hover {
        border-color: #ff4d7e !important;
        transform: translateY(-10px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
    }

    .testmonial-title {
        color: #ff4d7e !important; /* Nom en rose */
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .testmonial-body p {
        color: #adb5bd !important;
        font-style: italic;
        line-height: 1.7;
    }

    .stars {
        color: #ffc107; /* Or pour les étoiles */
        margin-bottom: 10px;
        display: block;
        font-size: 1.1rem;
    }
</style>

<div id="testmonial" class="container-fluid wow fadeIn">
    <h2 class="section-title my-5 text-center">AVIS CLIENTS</h2>
    
    <div class="container"> <div class="row mt-3 mb-5">

            <div class="col-md-4 my-3">
                <div class="testmonial-card">
                    <span class="stars">★★★★★</span>
                    <h3 class="testmonial-title">Jean Dupont</h3>
                    <div class="testmonial-body">
                        <p>
                            Une expérience absolument incroyable ! La cuisine de Coco Perla est exceptionnelle : 
                            des produits frais, des saveurs riches et des portions généreuses. 
                            Le personnel est incroyablement accueillant. Je reviendrai très bientôt !
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 my-3">
                <div class="testmonial-card">
                    <span class="stars">★★★★★</span>
                    <h3 class="testmonial-title">Marc Thomas</h3>
                    <div class="testmonial-body">
                        <p>
                            L'un des meilleurs restaurants que j'ai visités à Agadir. 
                            L'atmosphère est chaleureuse et élégante, et la carte offre une 
                            magnifique variété de plats. Les fruits de mer grillés étaient un pur délice. 
                            Hautement recommandé !
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 my-3">
                <div class="testmonial-card">
                    <span class="stars">★★★★★</span>
                    <h3 class="testmonial-title">Sonia Rey</h3>
                    <div class="testmonial-body">
                        <p>
                            Nous avons fêté notre anniversaire de mariage chez Coco Perla et ce fut une 
                            soirée magique. Le service était impeccable et l'ambiance parfaite. 
                            Merci d'avoir rendu ce moment inoubliable !
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>