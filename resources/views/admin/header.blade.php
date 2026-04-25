<style>
    /* Style personnalisé pour le Header */
    header.header {
        background-color: #1a1a1a;
        border-bottom: 1px solid #333;
        padding: 0.5rem 0;
    }

    .navbar {
        background: transparent !important;
        box-shadow: none !important;
    }

    .navbar-brand strong.text-primary {
        color: #ff4d7e !important; /* Votre rose signature */
    }

    .brand-text {
        letter-spacing: 2px;
        font-weight: 700;
    }

    /* Bouton Toggle Sidebar */
    .sidebar-toggle {
        background: #252525 !important;
        color: #ff4d7e !important;
        border-radius: 8px;
        margin-left: 15px;
        transition: all 0.3s;
    }

    .sidebar-toggle:hover {
        background: #ff4d7e !important;
        color: white !important;
    }

    /* Panneau de recherche moderne */
    .search-panel {
        background: rgba(0, 0, 0, 0.95) !important;
    }

    #searchForm input {
        border-bottom: 2px solid #ff4d7e !important;
        color: white;
        background: transparent;
    }

    #searchForm .submit {
        background: #ff4d7e !important;
        border-radius: 20px;
        padding: 5px 20px;
        text-transform: uppercase;
        font-weight: bold;
    }

    /* Bouton Logout Personnalisé */
    .btn-logout {
        background-color: transparent;
        border: 1px solid #ff4d7e;
        color: #ff4d7e;
        padding: 6px 18px;
        border-radius: 30px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-logout:hover {
        background-color: #ff4d7e;
        color: white;
        box-shadow: 0 0 15px rgba(255, 77, 126, 0.4);
    }
</style>
<link rel="shortcut icon" href="admin/img/favi.png">
<header class="header">
    <nav class="navbar navbar-expand-lg">
        <div class="search-panel">
            <div class="search-inner d-flex align-items-center justify-content-center">
                <div class="close-btn">Fermer <i class="fa fa-close"></i></div>
                <form id="searchForm" action="#">
                    <div class="form-group">
                        <input type="search" name="search" placeholder="Que recherchez-vous ?">
                        <button type="submit" class="submit">Rechercher</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="container-fluid d-flex align-items-center justify-content-between">
            <div class="navbar-header d-flex align-items-center">
                <a href="{{url('admin_dashboard')}}" class="navbar-brand">
                    <div class="brand-text brand-big visible text-uppercase">
                        <strong class="text-primary">Coco</strong><strong>Admin</strong>
                    </div>
                    <div class="brand-text brand-sm">
                        <strong class="text-primary">C</strong><strong>A</strong>
                    </div>
                </a>
                
                <button class="sidebar-toggle btn">
                    <i class="fa fa-long-arrow-left"></i>
                </button>
            </div>

            <div class="right-menu list-inline d-flex align-items-center mb-0">
                
                <div class="list-inline-item">
                    <a id="search" href="#" class="nav-link">
                        <i class="icon-search" style="color: #bbb;"></i>
                    </a>
                </div>

                <div class="list-inline-item logout ms-3">
                    <form method="POST" action="{{ route('logout') }}" x-data>
                        @csrf
                        <button type="submit" class="btn btn-logout">
                            <i class="fa fa-sign-out me-2"></i>Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
</header>