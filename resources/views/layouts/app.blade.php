<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marketplace - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        .sidebar { min-height: 100vh; background: #2E7D32; color: white; }
        .sidebar a { color: white; text-decoration: none; }
        .sidebar a:hover { background: #1B5E20; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        @auth
        <div class="col-md-2 sidebar p-0">
            <div class="p-3">
                <h5>Tsena Mora</h5>
                <hr class="text-white">
            </div>
            <ul class="nav flex-column px-2">
                <li class="nav-item">
                    <a class="nav-link py-2 px-3" href="/vendor/dashboard">
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link py-2 px-3" href="/vendor/products">
                        Mes Produits
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link py-2 px-3" href="/vendor/orders">
                        Commandes
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link py-2 px-3" href="/logout">
                        Déconnexion
                    </a>
                </li>
            </ul>
        </div>
        <div class="col-md-10 p-4">
        @else
        <div class="col-12 p-4">
        @endauth
            @yield('content')
        </div>
    </div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@yield('scripts')
</body>
</html>
