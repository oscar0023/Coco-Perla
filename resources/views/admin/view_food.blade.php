<!DOCTYPE html>
<html>
<head>
    @include('admin.css')
    <style>
        
        html, body {
            margin: 0;
            padding: 0;
            background-color: #121417;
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
            overflow-x: hidden;
        }

        .card-premium {
            background: #1c1f23;
            border: 1px solid #2d3136;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.5);
            padding: 1.5rem;
            margin-top: 1.5rem;
            width: 100%;
        }

        .title-gradient {
            color: #ff4d7e;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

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

        .price-badge {
            background: rgba(255, 77, 126, 0.1);
            color: #ff4d7e;
            padding: 5px 12px;
            border-radius: 6px;
            font-weight: 700;
        }

        .btn-coco {
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 600;
        }

        .btn-coco-pink { background-color: #ff4d7e; color: white; border: none; }

        .btn-outline-edit { border: 1px solid #444; color: #ccc; }
        .btn-outline-edit:hover { border-color: #ff4d7e; color: #ff4d7e; }

        .img-thumb { border-radius: 8px; object-fit: cover; border: 2px solid #2d3136; }
    </style>
    <link rel="shortcut icon" href="admin/img/favi.png">
</head>
<body>
    @include('admin.header')

    <div class="wrapper">
        @include('admin.sidebar')

        <div class="page-content">
            <div class="container-fluid p-4">

                <div class="d-flex justify-content-between align-items-end mb-2">
                    <div>
                        <h2 class="title-gradient mb-1">Carte du Restaurant</h2>
                        <p class="text-muted mb-0">Gestion de l'inventaire culinaire et des prix.</p>
                    </div>
                    <a href="{{url('add_food')}}" class="btn btn-coco btn-coco-pink">
                        <i class="bi bi-plus-lg me-2"></i>Nouveau Plat
                    </a>
                </div>

                <div class="card-premium">
                    <div class="table-responsive">
                        <table class="table-custom">
                            <thead>
                                <tr>
                                    <th style="width: 20%;">Nom du Plat</th>
                                    <th style="width: 40%;">Description</th>
                                    <th style="width: 10%;">Prix</th>
                                    <th class="text-center" style="width: 15%;">Aperçu</th>
                                    <th class="text-end" style="width: 15%;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data as $food)
                                <tr>
                                    <td class="fw-bold">{{$food->title}}</td>
                                    <td class="text-muted" style="font-size: 0.85rem;">
                                        {{ Str::limit($food->detail, 100) }}
                                    </td>
                                    <td><span class="price-badge">{{$food->price}} MAD</span></td>
                                    <td class="text-center">
                                        <img src="food_img/{{$food->image}}" class="img-thumb shadow-sm" width="80" height="55">
                                    </td>
                                    <td class="text-end">
                                        <div class="d-flex justify-content-end gap-2">
                                            <a href="{{url('update_food', $food->id)}}" class="btn btn-sm btn-outline-edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="{{url('delete_food', $food->id)}}" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer ?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @include('admin.js')
</body>
</html>