<style>
    /* Section Menu - Thème Sombre */
    #blog {
        background-color: #121417 !important;
        border-top: 1px solid #2d3136;
    }

    /* Titre de section */
    .section-title {
        color: #ff4d7e;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    /* Onglets (Pills) */
    .nav-pills .nav-link.active {
        background-color: #ff4d7e !important;
        color: white !important;
    }
    
    .nav-pills .nav-link {
        color: #6c757d;
        border: 1px solid #2d3136;
        margin: 0 5px;
    }

    /* Cartes de produits */
    .card.bg-transparent {
        background-color: #1c1f23 !important; /* Fond des cartes admin */
        border: 1px solid #2d3136 !important;
        border-radius: 12px;
        overflow: hidden;
        transition: 0.3s;
    }

    .card.bg-transparent:hover {
        border-color: #ff4d7e !important;
        transform: translateY(-5px);
    }

    /* Badge de prix */
    .badge-primary {
        background-color: #ff4d7e !important;
        font-size: 1.2rem;
        padding: 10px 15px;
        border-radius: 8px;
    }

    /* Titres et textes */
    .card-title {
        color: #ff4d7e;
        font-weight: 700;
    }

    .card-text {
        color: #a0aec0 !important;
    }

    /* Inputs et boutons de commande */
    .form-control {
        background-color: #24282d !important;
        border: 1px solid #2d3136 !important;
        color: white !important;
    }

    .btn-info {
        background-color: #ff4d7e !important;
        border: none !important;
        color: white !important;
        font-weight: 700;
        transition: 0.3s;
    }

    .btn-info:hover {
        background-color: #e6396a !important;
        box-shadow: 0 4px 12px rgba(255, 77, 126, 0.3);
    }
</style>

<div id="blog" class="container-fluid bg-dark text-light py-5 text-center wow fadeIn">
    <h2 class="section-title py-5">Notre Carte</h2>
    
    <div class="row justify-content-center">
        <div class="col-sm-7 col-md-4 mb-5">
            <ul class="nav nav-pills nav-justified mb-3" id="pills-tab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#foods" role="tab" aria-controls="pills-home" aria-selected="true">Tous nos plats</a>
                </li>
            </ul>
        </div>
    </div>

    <div class="tab-content" id="pills-tabContent">
        <div class="tab-pane fade show active" id="foods" role="tabpanel" aria-labelledby="pills-home-tab">
            <div class="row">
                @foreach($data as $data)
                    <div class="col-md-4 mb-4">
                        <div class="card bg-transparent border h-100 shadow-sm">
                            
                            <img 
                                src="food_img/{{$data->image}}" 
                                alt="{{$data->title}}"
                                class="card-img-top object-fit-cover"
                                style="height: 220px; border-bottom: 1px solid #2d3136;"
                            >

                            <div class="card-body d-flex flex-column">
                                <div class="text-center mb-3">
                                    <h1 class="text-center mb-2">
                                        <span class="badge badge-primary">{{$data->price}} MAD</span>
                                    </h1>
                                </div>
                                <h4 class="card-title">{{$data->title}}</h4>
                                <p class="card-text flex-grow-1">{{$data->detail}}</p>

                                <form action="{{url('add_cart', $data->id)}}" method="post" class="mt-auto">
                                    @csrf
                                    <div class="input-group">
                                        <input 
                                            type="number" 
                                            name="quantity" 
                                            value="1" 
                                            min="1" 
                                            required
                                            class="form-control"
                                            placeholder="Qté"
                                        >
                                        <button type="submit" class="btn btn-info">
                                            <i class="bi bi-cart-plus me-1"></i> Ajouter
                                        </button>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>