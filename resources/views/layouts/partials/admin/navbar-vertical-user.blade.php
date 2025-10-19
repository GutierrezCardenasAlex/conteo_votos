<!-- Sidebar -->
<nav class="navbar-vertical navbar bg-dark text-light vh-100">
    <div class="nav-scroller">

        <!-- Brand logo -->
        <a class="navbar-brand text-center py-4 d-block">
            <h5 class="text-light text-uppercase mb-3 fw-bold">Software de Conteos</h5>
            <img 
                src="{{ asset('admin_assets/images/login/logo.jpeg') }}" 
                alt="Logo" 
                class="img-fluid rounded-circle border border-secondary"
                style="width: 80px; height: 80px; object-fit: cover;">
        </a>

        <!-- Divider -->
        <hr class="border-secondary opacity-50 my-4">

        <!-- Navbar nav -->
        <ul class="navbar-nav flex-column px-2" id="sideNavbar">

            <!-- Dashboard -->
            <li class="nav-item">
                <a class="nav-link text-light d-flex align-items-center py-3 px-3 rounded" href="#!">
                    <i data-feather="home" class="icon-sm me-3"></i> 
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- Votos -->
            <li class="nav-item">
                <a class="nav-link text-light d-flex align-items-center py-3 px-3 rounded" href="{{ url('/admin/votos_todos') }}">
                    <i data-feather="clipboard" class="icon-sm me-3"></i> 
                    <span>Votos</span>
                </a>
            </li>

            <!-- Recintos -->
            <li class="nav-item">
                <a class="nav-link text-light d-flex align-items-center py-3 px-3 rounded" href="{{ route('recintos.index') }}">
                    <i data-feather="map-pin" class="icon-sm me-3"></i> 
                    <span>Recintos</span>
                </a>
            </li>

            <!-- Resultados -->
            <li class="nav-item">
                <a class="nav-link text-light d-flex align-items-center py-3 px-3 rounded" href="{{ route('resultados.index') }}">
                    <i data-feather="bar-chart-2" class="icon-sm me-3"></i> 
                    <span>Resultados</span>
                </a>
            </li>

        </ul>
    </div>
</nav>

<style>
    .navbar {
        width: full;
    }

    .nav-link {
        font-size: 15px;
        font-weight: 500;
        color: #d1d1d1;
        transition: background-color 0.2s, color 0.2s;
    }

    .nav-link:hover {
        background-color: #2a2a2a;
        color: #ffffff;
    }

    .nav-link i {
        color: #9ca3af;
    }

    .nav-link:hover i {
        color: #ffffff;
    }

    hr {
        margin: 1rem 0;
    }
</style>

<script>
    feather.replace(); // Activa los íconos Feather
</script>
