<!DOCTYPE html>
<html>
<head>
    <link rel="shortcut icon" href="admin/img/favi.png">
    @include('admin.css')
    <style>
        /* Harmonisation de la charte Coco Perla */
        .page-content {
            background-color: #1a1a1a; 
        }
        
        .custom-card {
            background-color: #222222 !important;
            border: 1px solid #333 !important;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            transition: transform 0.3s ease;
        }

        .text-coco-pink {
            color: #ff4d7e; /* Rose signature */
        }

        .btn-coco {
            background-color: #ff4d7e;
            border: none;
            color: white;
            font-weight: bold;
            transition: all 0.3s;
        }

        .btn-coco:hover {
            background-color: #e64471;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 77, 126, 0.3);
        }

        .form-control {
            background-color: #2d2d2d !important;
            border: 1px solid #444 !important;
            color: #eee !important;
            border-radius: 8px;
            padding: 12px;
        }

        .form-control:focus {
            border-color: #ff4d7e !important;
            box-shadow: 0 0 0 0.25rem rgba(255, 77, 126, 0.15);
        }

        label {
            font-weight: 500;
            margin-bottom: 8px;
            color: #bbb;
        }

        .input-group-text {
            background-color: #333;
            border: 1px solid #444;
            color: #ff4d7e;
        }
        #inputfile{
            padding: 5px !important;
        }
    </style>
</head>
<body>
    @include('admin.header')
    @include('admin.sidebar')

    <div class="page-content">
        <div class="page-header">
            <div class="container-fluid">

                <div class="row justify-content-center">
                    <div class="col-12 col-md-10 col-lg-7">

                        <div class="card custom-card rounded-4 p-4 mt-2">
                            <div class="text-center mb-4">
                                <h2 class="text-coco-pink fw-bold">Ajouter un Délice Culinaire</h2>
                                <p class="text-muted">Remplissez les détails pour présenter un nouveau plat sur votre menu.</p>
                                <hr class="border-secondary opacity-25 w-25 mx-auto">
                            </div>

                            <form action="{{url('upload_food')}}" method="post" enctype="multipart/form-data">
                                @csrf

                                <div class="row">
                                    <div class="col-md-8 mb-3">
                                        <label class="form-label">Nom du Plat</label>
                                        <input type="text" name="title" required
                                               class="form-control"
                                               placeholder="Ex: Saumon Grillé aux Herbes">
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Prix</label>
                                        <div class="input-group">
                                            <span class="input-group-text">MAD</span>
                                            <input type="number" step="0.01" name="price" required
                                                   class="form-control"
                                                   placeholder="0.00">
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="details" rows="4" required
                                              class="form-control"
                                              placeholder="Décrivez les ingrédients, les saveurs et la préparation..."></textarea>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Image du Plat</label>
                                    <input id="inputfile" type="file" name="img" required
                                           class="form-control">
                                    <small class="text-muted mt-1 d-block">Taille recommandée : 800x600px (JPG ou PNG).</small>
                                </div>

                                <div class="d-grid gap-2 pt-2">
                                    <button type="submit" class="btn btn-coco btn-lg rounded-3">
                                        <i class="bi bi-plus-lg me-2"></i>Publier au Menu
                                    </button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    @include('admin.js')
</body>
</html>