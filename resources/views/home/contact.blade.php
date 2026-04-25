<style>
    /* Section Contact - Harmonisation Coco Perla */
    #contact {
        background-color: #121417 !important;
        border-top: 1px solid #2d3136 !important;
    }

    /* Style de la partie texte */
    #contact .middle-items {
        background-color: #1c1f23; /* Fond de carte admin */
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    #contact h3 {
        color: #ff4d7e;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 25px;
    }

    #contact p {
        color: #a0aec0; /* Gris doux pour la lecture */
        line-height: 1.8;
    }

    /* Informations de contact (Icônes et texte) */
    .contact-info p {
        color: #e9ecef !important; /* Texte plus clair pour les infos clés */
        font-weight: 500;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
    }

    .contact-info span {
        color: #ff4d7e; /* Icônes en rose */
        font-size: 1.2rem;
        margin-right: 15px;
    }

    /* Ajustement de la carte pour éviter les bords blancs */
    #map {
        filter: grayscale(100%) invert(90%) contrast(90%); /* Optionnel : Rend la carte plus sombre pour fitter le design */
        border-right: 1px solid #2d3136;
    }
</style>

<div id="contact" class="container-fluid bg-dark text-light border-top wow fadeIn">
    <div class="row">
        <div class="col-md-6 px-0">
            <div id="map" style="width: 100%; height: 100%; min-height: 400px">
                <div id="map" style="width: 100%; height: 100%; min-height: 400px; border-radius: 12px;"></div>
                <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
                <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
                <script>
                    // Initialisation de la carte
                    var map = L.map('map').setView([30.40448, -9.52452], 12);

                    // Fond de carte OpenStreetMap CLAIRE (Standard)
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap'
                    }).addTo(map);

                    // Ajouter un marqueur
                    L.marker([30.40448, -9.52452])
                        .addTo(map)
                        .bindPopup("<b>Coco Perla</b>📍<br>Agadir")
                        .openPopup();
                    document.getElementById('map').style.filter = "none";
                </script>
                
            </div>   
        </div>
        <div class="col-md-6 px-5 has-height-lg middle-items py-5">
            <h3>NOUS TROUVER</h3>
            <p>Venez savourer une expérience culinaire inoubliable chez <strong>Coco Perla</strong>. 
                Que ce soit pour un déjeuner en famille, un dîner romantique ou une célébration spéciale, 
                nous sommes toujours ravis de vous accueillir. Nos portes sont ouvertes tous les jours, 
                et notre équipe est là pour rendre chaque visite vraiment mémorable.</p>
            
            <div class="contact-info mt-4">
                <p>
                    <span class="ti-location-pin"></span> 
                    CF3G+Q5X, Tillila, Agadir 80000, Maroc
                </p>
                <p>
                    <span class="ti-support"></span> 
                    (+212) 7 82 65 67 66
                </p>
                <p>
                    <span class="ti-email"></span>
                    cocoperla@gmail.com
                </p>
            </div>
        </div>
    </div>
</div>