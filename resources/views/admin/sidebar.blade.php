<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    /* 1. Reset & Fond global (Correction de la zone blanche) */
    html, body {
        margin: 0;
        padding: 0;
        background-color: #121417 !important;
        width: 100%;
    }

    /* 2. Structure Layout (Conservation stricte de d-flex) */
    .page-content {
        background-color: #121417 !important;
        min-height: 100vh;
        flex-grow: 1;
        width: 100% !important;
        max-width: none !important;
        overflow-x: hidden;
    }

    /* 3. Adaptation Sidebar (SANS toucher au HTML) */
    #sidebar {
        background-color: #1c1f23 !important;
        min-width: 250px;
    }

    #sidebar .title h1 {
        color: #ff4d7e !important; /* Rose CocoAdmin */
    }

    #sidebar ul li.active a {
        background-color: #24282d !important;
        border-left: 4px solid #ff4d7e;
        color: #ff4d7e !important;
    }

    /* 4. Carte du Formulaire (Centrée et Propre) */
    .card-premium {
        background: #1c1f23;
        border: 1px solid #2d3136;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.5);
        padding: 2rem;
        max-width: 850px;
        margin: 2rem auto; /* Centre le formulaire */
    }

    .title-gradient {
        color: #ff4d7e;
        font-weight: 800;
        text-align: center;
        margin-bottom: 1.5rem;
    }

    /* 5. Éléments de formulaire */
    .form-group-custom {
        margin-bottom: 1.2rem;
    }

    label {
        color: #6c757d;
        text-transform: uppercase;
        font-size: 0.75rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        display: block;
    }

    input[type="text"], textarea, input[type="file"] {
        width: 100%;
        background-color: #24282d !important;
        border: 1px solid #2d3136 !important;
        color: #e9ecef !important;
        padding: 12px;
        border-radius: 8px;
    }

    input:focus, textarea:focus {
        border-color: #ff4d7e !important;
        outline: none;
    }

    /* 6. Bouton & Image */
    .btn-coco-update {
        background-color: #ff4d7e;
        color: white;
        border: none;
        padding: 12px 30px;
        border-radius: 8px;
        font-weight: 700;
        width: 100%;
        transition: 0.3s;
        cursor: pointer;
    }

    .current-img-container {
        background: #121417;
        padding: 10px;
        border-radius: 10px;
        border: 1px dashed #444;
        display: inline-block;
    }

    .img-preview {
        border-radius: 6px;
        object-fit: cover;
    }
</style>
<link rel="shortcut icon" href="admin/img/favi.png">
</head>
<body>

<div class="d-flex align-items-stretch">
      <!-- Sidebar Navigation-->
      <nav id="sidebar">
        <!-- Sidebar Header-->
        <div class="sidebar-header d-flex align-items-center">
          <div class="avatar"><img src="admin/img/avatar-6.jpg" alt="..." class="img-fluid rounded-circle"></div>
          <div class="title">
            <h1 class="h5">Nicolas JACKSON</h1>
            <p>Manager</p>
          </div>
        </div>
        <ul class="list-unstyled">
                <li class="active"><a href="{{url('/home')}}"> <i class="icon-home"></i>Accueil</a></li>
                <li><a href="#exampledropdownDropdown" aria-expanded="false" data-toggle="collapse"> <i class="icon-windows"></i>Plat</a>
                  <ul id="exampledropdownDropdown" class="collapse list-unstyled ">
                    <li><a href="{{url('add_food')}}">Ajouter un Plat</a></li>
                    <li><a href="{{url('view_food')}}">Plats Disponibles</a></li>
                  </ul>
                </li>
                <li><a href="{{url('orders')}}"> <i class="icon-logout"></i>Commandes</a></li>
                <li><a href="{{url('reservations')}}"> <i class="icon-logout"></i>Reservations</a></li>
      </nav>
      <!-- Sidebar Navigation end-->
    
  
</body>
</html>