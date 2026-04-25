<style>
    /* Section Réservation */
    #book-table {
        background-color: #121417; /* Fond sombre cohérent */
        position: relative;
        padding: 80px 0;
        border-top: 1px solid #2d3136;
    }

    /* Si tu utilises une image de fond avec .has-bg-overlay */
    .has-bg-overlay {
        background-image: url('ton-image-de-fond.jpg'); /* Optionnel */
        background-size: cover;
        background-position: center;
    }

    .has-bg-overlay::before {
        content: "";
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(18, 20, 23, 0.85); /* Overlay sombre pour lisibilité */
        z-index: 1;
    }

    #book-table > div {
        position: relative;
        z-index: 2; /* Passe au-dessus de l'overlay */
    }

    /* Titre de section */
    .section-title {
        color: #ff4d7e;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 3px;
    }

    /* Styling des champs de saisie */
    .custom-form-control {
        background-color: rgba(36, 40, 45, 0.9) !important;
        border: 1px solid #2d3136 !important;
        color: #e9ecef !important;
        border-radius: 8px !important;
        transition: 0.3s;
    }

    .custom-form-control:focus {
        border-color: #ff4d7e !important;
        box-shadow: 0 0 0 0.2rem rgba(255, 77, 126, 0.25) !important;
        background-color: #1c1f23 !important;
    }

    /* Placeholder style */
    .custom-form-control::placeholder {
        color: #6c757d !important;
        text-transform: uppercase;
        font-size: 0.8rem;
    }

    /* Bouton de réservation Rose */
    #rounded-btn {
        background-color: #ff4d7e !important;
        border: none !important;
        color: white !important;
        font-weight: 700;
        text-transform: uppercase;
        padding: 15px 40px;
        border-radius: 50px !important; /* Bouton bien arrondi côté client */
        transition: 0.3s;
        letter-spacing: 1px;
    }

    #rounded-btn:hover {
        background-color: #e6396a !important;
        box-shadow: 0 8px 20px rgba(255, 77, 126, 0.4);
        transform: translateY(-2px);
    }

    /* Correction pour l'icône calendrier/heure sur certains navigateurs */
    input::-webkit-calendar-picker-indicator {
        filter: invert(1); /* Rend les icônes blanches pour le mode sombre */
        cursor: pointer;
    }
</style>

<div class="container-fluid has-bg-overlay text-center text-light has-height-lg middle-items" id="book-table">
    <div class="container">
        <h2 class="section-title mb-5">Réserver une Table</h2>
        
        <form action="{{url('book_table')}}" method="Post">
            @csrf
            <div class="row mb-5">
                <div class="col-sm-6 col-md-3 col-xs-12 my-2">
                    <input type="tel" name="phone" class="form-control form-control-lg custom-form-control" placeholder="Numéro de Téléphone" required>
                </div>
                <div class="col-sm-6 col-md-3 col-xs-12 my-2">
                    <input type="number" name="n_guest" class="form-control form-control-lg custom-form-control" placeholder="Nombre de personnes" max="20" min="1" required>
                </div>
                <div class="col-sm-6 col-md-3 col-xs-12 my-2">
                    <input type="time" name="time" class="form-control form-control-lg custom-form-control" required>
                </div>
                <div class="col-sm-6 col-md-3 col-xs-12 my-2">
                    <input type="date" name="date" class="form-control form-control-lg custom-form-control" required>
                </div>
            </div>
            <input class="btn btn-lg btn-primary shadow" id="rounded-btn" type="submit" value="Confirmer la réservation">
        </form>
    </div>
</div>