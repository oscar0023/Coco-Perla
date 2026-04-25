<!DOCTYPE html>
<html>
<head>
    <link rel="shortcut icon" href="admin/img/favi.png">
    @include('admin.css')
    <style>
        /* Table Style Coco Perla */
        .table-container {
            background: #222;
            border-radius: 15px;
            padding: 20px;
            border: 1px solid #333;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .table thead th {
            background-color: #1a1a1a !important;
            color: #ff4d7e !important; /* Rose Coco */
            border-bottom: 2px solid #333 !important;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            padding: 15px !important;
        }

        .table tbody td {
            padding: 15px !important;
            border-bottom: 1px solid #2d2d2d !important;
            color: #ccc;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(255, 77, 126, 0.05) !important;
        }

        /* Status Badge Style */
        .badge-status {
            padding: 8px 12px;
            border-radius: 6px;
            font-weight: 500;
        }

        /* Style des images */
        .food-img-preview {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #444;
        }

        /* Boutons d'action compacts */
        .btn-action {
            width: 35px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .text-coco-pink { color: #ff4d7e; }
    </style>
</head>
<body>
    @include('admin.header')
    @include('admin.sidebar')

    <div class="page-content">
        <div class="page-header">
            <div class="container-fluid">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="text-coco-pink fw-bold mb-0">
                            <i class="bi bi-cart3 me-2"></i>Gestion des Commandes
                        </h3>
                        <p class="text-muted small">Suivi en temps réel des demandes clients.</p>
                    </div>
                    <span class="badge bg-dark border border-secondary p-2">
                        {{ count($data) }} commande(s) au total
                    </span>
                </div>

                <div class="table-container">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle text-center mb-0">
                            <thead>
                                <tr>
                                    <th>Client</th>
                                    <th>Contact</th>
                                    <th>Adresse</th>
                                    <th>Plat</th>
                                    <th>Qté</th>
                                    <th>Image</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data as $order)
                                <tr>
                                    <td class="fw-bold text-white">{{$order->name}}</td>
                                    <td class="text-start small">
                                        <div class="d-flex flex-column">
                                            <span><i class="bi bi-envelope me-1 text-muted"></i>{{$order->email}}</span>
                                            <span><i class="bi bi-telephone me-1 text-muted"></i>{{$order->phone}}</span>
                                        </div>
                                    </td>
                                    <td class="small text-muted">{{Str::limit($order->address, 25)}}</td>
                                    <td class="fw-bold">{{$order->title}}</td>
                                    <td><span class="text-coco-pink fw-bold">x{{$order->quantity}}</span></td>
                                    <td>
                                        <img src="food_img/{{$order->image}}" alt="" class="food-img-preview shadow-sm">
                                    </td>
                                    <td>
                                        @if($order->delevery_status == 'On the way')
                                            <span class="badge bg-info text-dark badge-status">En route</span>
                                        @elseif($order->delevery_status == 'Delivered')
                                            <span class="badge bg-success badge-status">Livré</span>
                                        @elseif($order->delevery_status == 'Canceled')
                                            <span class="badge bg-danger badge-status">Annulé</span>
                                        @else
                                            <span class="badge bg-warning text-dark badge-status">{{$order->delevery_status}}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2 justify-content-center">
                                            <a onclick="return confirm('Passer en livraison ?')"
                                               class="btn btn-outline-info btn-sm btn-action shadow-sm"
                                               href="{{url('on_the_way', $order->id)}}" title="En route">
                                                <i class="bi bi-truck"></i>
                                            </a>
                                            <a onclick="return confirm('Confirmer la livraison ?')"
                                               class="btn btn-outline-success btn-sm btn-action shadow-sm"
                                               href="{{url('delivered', $order->id)}}" title="Livré">
                                                <i class="bi bi-check2-circle"></i>
                                            </a>
                                            <a onclick="return confirm('Annuler la commande ?')"
                                               class="btn btn-outline-danger btn-sm btn-action shadow-sm"
                                               href="{{url('canceled', $order->id)}}" title="Annuler">
                                                <i class="bi bi-x-lg"></i>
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