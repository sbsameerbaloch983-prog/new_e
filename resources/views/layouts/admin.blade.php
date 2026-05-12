<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | STARLUXE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            background: rgba(15, 15, 15, 0.9);
            backdrop-filter: blur(20px);
            border-right: 1px solid var(--glass-border);
            z-index: 1000;
        }
        .main-content {
            margin-left: 250px;
            padding: 30px;
        }
        .nav-link {
            color: #ccc;
            padding: 12px 20px;
            border-radius: 10px;
            margin: 5px 15px;
            transition: 0.3s;
        }
        .nav-link:hover, .nav-link.active {
            background: var(--glass-bg);
            color: var(--secondary-color);
        }
        .nav-link i {
            margin-right: 10px;
        }
    </style>
</head>
<body>

    <div class="sidebar d-none d-lg-block">
        <div class="p-4 text-center">
            <h4 class="fw-bold"><span style="color: var(--secondary-color)">STAR</span>LUXE</h4>
            <small class="text-secondary">ADMIN PANEL</small>
        </div>
        <nav class="nav flex-column mt-4">
            <a class="nav-link active" href="#"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a class="nav-link" href="#"><i class="bi bi-box-seam"></i> Products</a>
            <a class="nav-link" href="#"><i class="bi bi-grid"></i> Categories</a>
            <a class="nav-link" href="#"><i class="bi bi-cart-check"></i> Orders</a>
            <a class="nav-link" href="#"><i class="bi bi-people"></i> Customers</a>
            <a class="nav-link" href="#"><i class="bi bi-megaphone"></i> Banners</a>
            <a class="nav-link" href="#"><i class="bi bi-gear"></i> Settings</a>
        </nav>
    </div>

    <div class="main-content">
        <!-- Top Header -->
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold mb-0">Dashboard Overview</h2>
                <p class="text-secondary mb-0">Welcome back, Administrator</p>
            </div>
            <div class="d-flex align-items-center">
                <button class="btn btn-premium btn-sm me-3">View Site</button>
                <div class="glass-card p-2 rounded-circle" style="width: 40px; height: 40px">
                    <i class="bi bi-person"></i>
                </div>
            </div>
        </div>

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    @yield('scripts')
</body>
</html>
