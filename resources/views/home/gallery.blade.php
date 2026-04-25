<style>
    /* Section Galerie - Harmonisation */
    #gallary {
        background-color: #121417 !important;
        border-top: 1px solid #2d3136;
        padding: 60px 0;
    }

    .section-title {
        color: #ff4d7e;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 3px;
    }

    /* Conteneur d'images */
    .gallary {
        background-color: #121417;
        margin: 0;
    }

    .gallary-item {
        padding: 0;
        overflow: hidden;
        position: relative;
    }

    .gallary-img {
        width: 100%;
        height: 300px;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    /* Overlay Rose Coco au survol */
    .gallary-overlay {
        background-color: rgba(255, 77, 126, 0.85) !important;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: 0.4s;
        text-decoration: none !important;
    }

    .gallary-item:hover .gallary-overlay {
        opacity: 1;
    }

    .gallary-item:hover .gallary-img {
        transform: scale(1.1);
    }

    .gallary-icon {
        color: white;
        font-size: 2rem;
    }
</style>

<div id="gallary" class="text-center bg-dark text-light has-height-md middle-items wow fadeIn">
    <h2 class="section-title">NOTRE GALERIE</h2>
</div>

<div class="gallary row no-gutters">
    <div class="col-sm-6 col-lg-3 gallary-item wow fadeIn">
        <img src="assets/imgs/gallary-1.jpg" alt="Plat Coco Perla" class="gallary-img">
        <a href="#" class="gallary-overlay">
            <i class="gallary-icon ti-plus"></i>
        </a>
    </div>

    <div class="col-sm-6 col-lg-3 gallary-item wow fadeIn">
        <img src="assets/imgs/gallary-2.jpg" alt="Plat Coco Perla" class="gallary-img">
        <a href="#" class="gallary-overlay">
            <i class="gallary-icon ti-plus"></i>
        </a>
    </div>

    <div class="col-sm-6 col-lg-3 gallary-item wow fadeIn">
        <img src="assets/imgs/gallary-3.jpg" alt="Plat Coco Perla" class="gallary-img">
        <a href="#" class="gallary-overlay">
            <i class="gallary-icon ti-plus"></i>
        </a>
    </div>

    <div class="col-sm-6 col-lg-3 gallary-item wow fadeIn">
        <img src="assets/imgs/gallary-4.jpg" alt="Plat Coco Perla" class="gallary-img">
        <a href="#" class="gallary-overlay">
            <i class="gallary-icon ti-plus"></i>
        </a>
    </div>

    <div class="col-sm-6 col-lg-3 gallary-item wow fadeIn">
        <img src="assets/imgs/gallary-5.jpg" alt="Ambiance Coco Perla" class="gallary-img">
        <a href="#" class="gallary-overlay">
            <i class="gallary-icon ti-plus"></i>
        </a>
    </div>

    <div class="col-sm-6 col-lg-3 gallary-item wow fadeIn">
        <img src="assets/imgs/gallary-6.jpg" alt="Ambiance Coco Perla" class="gallary-img">
        <a href="#" class="gallary-overlay">
            <i class="gallary-icon ti-plus"></i>
        </a>
    </div>

    <div class="col-sm-6 col-lg-3 gallary-item wow fadeIn">
        <img src="assets/imgs/gallary-7.jpg" alt="Ambiance Coco Perla" class="gallary-img">
        <a href="#" class="gallary-overlay">
            <i class="gallary-icon ti-plus"></i>
        </a>
    </div>

    <div class="col-sm-6 col-lg-3 gallary-item wow fadeIn">
        <img src="assets/imgs/gallary-8.jpg" alt="Ambiance Coco Perla" class="gallary-img">
        <a href="#" class="gallary-overlay">
            <i class="gallary-icon ti-plus"></i>
        </a>
    </div>
</div>