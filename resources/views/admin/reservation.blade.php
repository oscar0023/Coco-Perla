<!DOCTYPE html>
<html>
<head>
    @include('admin.css')
    <link rel="shortcut icon" href="admin/img/favi.png">
    <style>
        /* Style Premium Coco Perla */
        .page-content {
            background-color: #1a1a1a;
        }

        .reservation-container {
            background: #222;
            border-radius: 15px;
            padding: 25px;
            border: 1px solid #333;
            box-shadow: 0 10px 30px rgba(0,0,0,0.4);
        }

        .text-coco-pink {
            color: #ff4d7e !important;
        }

        .table thead th {
            background-color: #1a1a1a !important;
            color: #ff4d7e !important;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 1.5px;
            border-bottom: 2px solid #333 !important;
            padding: 18px !important;
        }

        .table tbody td {
            padding: 15px !important;
            vertical-align: middle;
            border-bottom: 1px solid #2d2d2d !important;
            color: #eee;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(255, 77, 126, 0.05) !important;
        }

        .badge-guest {
            background: rgba(255, 77, 126, 0.1) !important;
            color: #ff4d7e !important;
            border: 1px solid rgba(255, 77, 126, 0.3);
            font-weight: bold;
            padding: 8px 12px;
        }

        .badge-time {
            background-color: #333 !important;
            color: #0dcaf0 !important; /* Couleur info pour l'heure */
            border: 1px solid #444;
            padding: 8px 12px;
        }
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
                            <i class="bi bi-calendar-check me-2"></i>Gestion des Réservations
                        </h3>
                        <p class="text-muted small">Consultez et gérez les tables réservées pour votre établissement.</p>
                    </div>
                    <span class="badge bg-dark border border-secondary p-2">
                        {{ count($data) }} réservation(s) au total
                    </span>
                </div>

                <div class="reservation-container">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover text-center align-middle mb-0">
                            <thead>
                                <tr>
                                    <th><i class="bi bi-telephone me-2"></i>Téléphone</th>
                                    <th><i class="bi bi-people me-2"></i>Nombre de Convives</th>
                                    <th><i class="bi bi-calendar3 me-2"></i>Date prévue</th>
                                    <th><i class="bi bi-clock me-2"></i>Heure</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data as $reservation)
                                <tr>
                                    <td>
                                        <a href="tel:{{$reservation->phone}}" class="text-info text-decoration-none fw-bold">
                                            <i class="bi bi-telephone-outbound me-2"></i>{{$reservation->phone}}
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge badge-guest fs-6">
                                            {{$reservation->guest}} personne(s)
                                        </span>
                                    </td>
                                    <td class="fw-bold text-white">
                                        {{ \Carbon\Carbon::parse($reservation->date)->format('d/m/Y') }}
                                    </td>
                                    <td>
                                        <span class="badge badge-time fs-6">
                                            <i class="bi bi-alarm me-2"></i>{{$reservation->time}}
                                        </span>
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