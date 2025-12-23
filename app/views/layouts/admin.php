<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Chombueng Marathon</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #343a40; /* Dark sidebar */
            color: white;
            padding-top: 56px; /* Height of fixed navbar */
            transition: all 0.3s;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 10px 15px;
        }
        .sidebar .nav-link.active,
        .sidebar .nav-link:hover {
            color: white;
            background-color: #007bff; /* Primary blue for active/hover */
        }
        .content {
            margin-left: 250px;
            padding: 20px;
        }
        .navbar-brand {
            padding-left: 20px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="/marathon/public/admin/dashboard">Admin Dashboard</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#">Welcome, <?php echo htmlspecialchars($adminFullName ?? 'Admin'); ?>!</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/marathon/public/logout"><i class="bi bi-box-arrow-right"></i> Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="sidebar">
        <div class="list-group list-group-flush">
            <a href="/marathon/public/admin/dashboard" class="list-group-item list-group-item-action bg-dark text-white">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="/marathon/public/admin/registrations" class="list-group-item list-group-item-action bg-dark text-white">
                <i class="bi bi-card-checklist"></i> Registrations
            </a>
            <a href="/marathon/public/admin/runners" class="list-group-item list-group-item-action bg-dark text-white">
                <i class="bi bi-person-lines-fill"></i> Runners
            </a>
            <a href="/marathon/public/admin/race-categories" class="list-group-item list-group-item-action bg-dark text-white">
                <i class="bi bi-trophy"></i> Race Categories
            </a>
            <a href="/marathon/public/admin/price-rates" class="list-group-item list-group-item-action bg-dark text-white">
                <i class="bi bi-currency-dollar"></i> Price Rates
            </a>
            <a href="/marathon/public/admin/shipping-options" class="list-group-item list-group-item-action bg-dark text-white">
                <i class="bi bi-truck"></i> Shipping Options
            </a>
        </div>
    </div>

    <div class="content">
        <?php echo $content ?? ''; ?>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
