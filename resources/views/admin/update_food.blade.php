<!DOCTYPE html>
<html>
<head> 
    <base href="/admin">
    @include('admin.css')
    <style>
    /* 1. Base et Layout */
    html, body {
        margin: 0;
        padding: 0;
        background-color: #121417;
        width: 100%;
    }

    .wrapper {
        display: flex;
        min-height: 100vh;
        width: 100%;
    }

    .page-content {
        background-color: #121417 !important;
        min-height: 100vh;
        flex-grow: 1;
        width: 100% !important;
        max-width: none !important;
        display: block !important;
        overflow-x: hidden;
    }

    .container-fluid {
        width: 100% !important;
        max-width: 100% !important;
        padding: 2rem !important;
    }

    /* 2. Composants de Carte */
    .card-premium {
        background: #1c1f23;
        border: 1px solid #2d3136;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.5);
        padding: 2rem;
        margin-top: 1.5rem;
        width: 100%;
        margin: auto;
        /* Note : Pour les formulaires, vous pouvez ajouter une classe .mx-auto si besoin de centrer */
    }

    .title-gradient {
        color: #ff4d7e;
        font-weight: 800;
        letter-spacing: -0.5px;
    }

    /* 3. Tableaux */
    .table-custom {
        border-collapse: separate;
        border-spacing: 0 10px;
        width: 100%;
        margin: 0;
    }

    .table-custom thead th {
        color: #6c757d;
        text-transform: uppercase;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 1rem;
    }

    .table-custom tbody tr {
        background-color: #24282d;
        transition: all 0.2s ease;
    }

    .table-custom td {
        padding: 1.2rem;
        color: #e9ecef;
        vertical-align: middle;
    }

    .table-custom td:first-child { border-radius: 10px 0 0 10px; }
    .table-custom td:last-child  { border-radius: 0 10px 10px 0; }

    /* 4. Formulaires et Inputs */
    .form-group-custom {
        margin-bottom: 1.5rem;
    }

    label {
        display: block;
        color: #6c757d;
        text-transform: uppercase;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 1px;
        margin-bottom: 0.5rem;
    }

    input[type="text"], textarea, input[type="file"] {
        width: 100%;
        background-color: #24282d !important;
        border: 1px solid #2d3136 !important;
        color: #e9ecef !important;
        padding: 12px;
        border-radius: 8px;
        transition: 0.3s;
    }

    input:focus, textarea:focus {
        border-color: #ff4d7e !important;
        outline: none;
        box-shadow: 0 0 0 2px rgba(255, 77, 126, 0.2);
    }

    /* 5. Éléments Visuels et Boutons */
    .price-badge {
        background: rgba(255, 77, 126, 0.1);
        color: #ff4d7e;
        padding: 5px 12px;
        border-radius: 6px;
        font-weight: 700;
    }

    .img-thumb, .img-preview {
        border-radius: 8px;
        object-fit: cover;
        border: 2px solid #2d3136;
    }

    .current-img-container {
        background: #121417;
        padding: 10px;
        border-radius: 10px;
        display: inline-block;
        border: 1px dashed #444;
        margin-bottom: 10px;
    }

    .btn-coco {
        border-radius: 8px;
        padding: 10px 20px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
        border: none;
        text-decoration: none;
        display: inline-block;
    }

    .btn-coco-pink, .btn-coco-update {
        background-color: #ff4d7e;
        color: white !important;
    }

    .btn-coco-pink:hover, .btn-coco-update:hover {
        background-color: #e6396a;
        box-shadow: 0 5px 15px rgba(255, 77, 126, 0.3);
    }

    .btn-outline-edit {
        border: 1px solid #444;
        color: #ccc;
        background: transparent;
    }

    .btn-outline-edit:hover {
        border-color: #ff4d7e;
        color: #ff4d7e;
    }
</style>
<link rel="shortcut icon" href="admin/img/favi.png">
</head>
<body>
    @include('admin.header')
    
    <div class="d-flex align-items-stretch">
        @include('admin.sidebar')

        <div class="page-content">
            <div class="container-fluid">
                
                <div class="text-center mb-4">
                    <h2 class="title-gradient">Modifier le Délice</h2>
                    <p class="text-muted small">Mise à jour des informations de : <strong>{{$food->title}}</strong></p>
                </div>

                <div class="card-premium">
                    <form action="{{url('edit_food', $food->id)}}" method="post" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="form-group-custom">
                            <label>Nom du Plat</label>
                            <input type="text" name="title" value="{{$food->title}}" placeholder="Ex: Saumon Grillé aux Herbes">
                        </div>

                        <div class="form-group-custom">
                            <label>Description détaillée</label>
                            <textarea name="details" rows="4">{{$food->detail}}</textarea>
                        </div>

                        <div class="form-group-custom">
                            <label>Prix (MAD)</label>
                            <input type="text" name="price" value="{{$food->price}}">
                        </div>

                        <div class="form-group-custom">
                            <label>Image Actuelle</label>
                            <div class="current-img-container">
                                <img class="img-preview" src="food_img/{{$food->image}}" width="150" height="110">
                            </div>
                        </div>

                        <div class="form-group-custom">
                            <label>Remplacer l'image (optionnel)</label>
                            <input type="file" name="image">
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn-coco-update">
                                <i class="bi bi-check-circle me-2"></i>Enregistrer les modifications
                            </button>
                        </div>

                    </form>
                </div>
               
            </div>
        </div>
    </div>

    @include('admin.js')
</body>
</html>