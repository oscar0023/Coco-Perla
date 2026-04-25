<link rel="shortcut icon" href="admin/img/favi.png">
<style>
    .statistic-block {
        background: #222 !important;
        border: 1px solid #333 !important;
        border-radius: 15px !important;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    }

    .statistic-block:hover {
        transform: translateY(-5px);
        border-color: #ff4d7e !important;
    }

    .statistic-block strong {
        color: #bbb !important;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .statistic-block .number {
        font-size: 2rem !important;
        font-weight: 700 !important;
        color: #fff !important;
    }

    /* Couleurs thématiques pour les chiffres et barres */
    .text-coco { color: #ff4d7e !important; }
    .bg-coco { background-color: #ff4d7e !important; }
    
    .text-order { color: #ff85a2 !important; }
    .bg-order { background-color: #ff85a2 !important; }

    .progress {
        background-color: #333 !important;
        height: 6px !important;
        border-radius: 10px;
    }

    .icon-box {
        font-size: 1.5rem;
        margin-bottom: 10px;
        color: #ff4d7e;
    }
</style>

<div class="page-header mt-3">
    <div class="container-fluid">
        <h2 class="h5 no-margin-bottom text-coco-pink fw-bold">VUE D'ENSEMBLE</h2>
    </div>
</div>

<section class="no-padding-top no-padding-bottom mt-4">
    <div class="container-fluid">
        <div class="row">
            
            <div class="col-md-3 col-sm-6">
                <div class="statistic-block block">
                    <div class="progress-details d-flex align-items-end justify-content-between">
                        <div class="title">
                            <div class="icon-box"><i class="icon-user-1"></i></div>
                            <strong>Utilisateurs</strong>
                        </div>
                        <div class="number text-coco">{{$total_user}}</div>
                    </div>
                    <div class="progress progress-template">
                        <div role="progressbar" style="width: 100%" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-coco"></div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="statistic-block block">
                    <div class="progress-details d-flex align-items-end justify-content-between">
                        <div class="title">
                            <div class="icon-box"><i class="icon-contract"></i></div>
                            <strong>Plats Menu</strong>
                        </div>
                        <div class="number text-order">{{$total_food}}</div>
                    </div>
                    <div class="progress progress-template">
                        <div role="progressbar" style="width: 100%" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-order"></div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="statistic-block block">
                    <div class="progress-details d-flex align-items-end justify-content-between">
                        <div class="title">
                            <div class="icon-box"><i class="icon-paper-and-pencil"></i></div>
                            <strong>Commandes</strong>
                        </div>
                        <div class="number text-coco">{{$total_order}}</div>
                    </div>
                    <div class="progress progress-template">
                        <div role="progressbar" style="width: 100%" aria-valuenow="55" aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-coco"></div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="statistic-block block">
                    <div class="progress-details d-flex align-items-end justify-content-between">
                        <div class="title">
                            <div class="icon-box"><i class="icon-writing-whiteboard"></i></div>
                            <strong>Livrées</strong>
                        </div>
                        <div class="number text-order">{{$total_delivered}}</div>
                    </div>
                    <div class="progress progress-template">
                        <div role="progressbar" style="width: 100%" aria-valuenow="35" aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-order"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>