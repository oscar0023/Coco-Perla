<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="shortcut icon" href="public/assets/imgs/favi.png">
    @include('home.css')
    <style>
        /* Harmonisation globale de la page Panier */
        body {
            background-color: #121417 !important;
        }

        .custom-navbar {
            background-color: #121417 !important;
            border-bottom: 1px solid #2d3136;
        }

        .brand-txt {
            color: #ff4d7e !important;
            font-weight: 800;
            text-transform: uppercase;
        }

        /* Table de commande style CocoAdmin */
        .table-custom-container {
            border: 1px solid #2d3136 !important;
            border-radius: 10px;
            overflow: hidden;
            background-color: #1c1f23;
        }

        .table thead {
            background-color: #ff4d7e !important;
            color: white;
            border: none;
        }

        .table-dark {
            background-color: #1c1f23 !important;
            margin-bottom: 0;
        }

        .text-rose {
            color: #ff4d7e !important;
        }

        /* Formulaire de confirmation */
        .card-confirm {
            background-color: #1c1f23 !important;
            border: 1px solid #2d3136 !important;
            border-radius: 10px;
        }

        .form-control-coco {
            background-color: #121417 !important;
            border: 1px solid #2d3136 !important;
            color: #e9ecef !important;
            padding: 12px;
        }

        .form-control-coco:focus {
            border-color: #ff4d7e !important;
            box-shadow: none;
            background-color: #121417 !important;
            color: white !important;
        }

        .btn-coco {
            background-color: #ff4d7e !important;
            border: none !important;
            font-weight: 800;
            text-transform: uppercase;
            padding: 15px;
            transition: 0.3s;
        }

        .btn-coco:hover {
            background-color: #e6396a !important;
            transform: translateY(-2px);
        }
    </style>
</head>
<body data-spy="scroll" data-target=".navbar" data-offset="40" id="home">

<nav class="custom-navbar navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" href="{{url('/')}}">Accueil</a>
            </li>
        </ul>
        <a class="navbar-brand m-auto" href="{{url('/')}}">
            <img src="assets/imgs/logo.svg" style="width: 30px;" alt="">
            <span class="brand-txt">Coco Perla</span>
        </a>
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" href="{{url('/')}}">La Carte</a>
            </li>
            @auth
                <li class="nav-item">
                    <a class="nav-link active text-rose" href="{{url('my_cart')}}">Panier</a>
                </li>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-outline-light btn-sm ms-lg-3" type="submit" style="border-radius: 50px;">Déconnexion</button>
                </form>
            @endauth
        </ul>
    </div>
</nav>

<br><br><br>

<section class="min-vh-100 pt-5" style="background-color: #121417;">
    <div class="container pt-4">

        <div class="row justify-content-center mb-5">
            <div class="col-12 col-xl-10">
                <div class="table-custom-container">
                    <table class="table table-dark table-hover text-center align-middle">
                        <thead>
                            <tr>
                                <th>Plat</th>
                                <th>Prix</th>
                                <th>Quantité</th>
                                <th>Aperçu</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $total_price = 0; ?>
                            @foreach($data as $item)
                            <tr>
                                <td class="fw-bold">{{$item->title}}</td>
                                <td class="text-rose fw-bold">{{$item->price}} DH</td>
                                <td>{{$item->quantity}}</td>
                                <td>
                                    <img src="food_img/{{$item->image}}" alt="{{$item->title}}"
                                         class="rounded" style="width: 80px; height: 60px; object-fit: cover; border: 1px solid #2d3136;">
                                </td>
                                <td>
                                    <a onclick="return confirm('Voulez-vous supprimer ce plat ?')"
                                       class="btn btn-outline-danger btn-sm"
                                       href="{{url('remove_cart', $item->id)}}">
                                        Retirer
                                    </a>
                                </td>
                            </tr>
                            <?php $total_price += $item->price; ?>
                            @endforeach
                        </tbody>
                        <tfoot style="border-top: 2px solid #2d3136;">
                            <tr>
                                <td colspan="5" class="text-end fw-bold fs-5 text-rose pe-5 py-3">
                                    TOTAL : {{$total_price}} MAD
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="row justify-content-center pb-5">
            <div class="col-12 col-md-6">
                <div class="card card-confirm p-4">
                    <h4 class="text-center mb-4 text-rose">
                        Confirmer votre Commande
                    </h4>
                    <form action="{{url('confirm_order')}}" method="post">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label text-muted small uppercase">Nom Complet</label>
                            <input type="text" name="name" class="form-control form-control-coco"
                                   value="{{Auth()->user()->name}}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted small">Email</label>
                            <input type="email" name="email" class="form-control form-control-coco"
                                   value="{{Auth()->user()->email}}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted small">Adresse de Livraison</label>
                            <input type="text" name="address" class="form-control form-control-coco"
                                   value="{{Auth()->user()->address}}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted small">Téléphone</label>
                            <input type="text" name="phone" class="form-control form-control-coco"
                                   value="{{Auth()->user()->phone}}" required>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-coco btn-lg">
                                Passer la commande
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

</body>
</html>