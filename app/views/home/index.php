<style>
    /* Custom CSS for card hover effect */
    .race-card {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        border: none;
        overflow: hidden; /* Ensures no content spills out during transform */
    }
    .race-card:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 1rem 3rem rgba(0,0,0,.175)!important;
    }
    .hero-banner {
        background: linear-gradient(45deg, #007bff, #00c6ff);
        color: white;
        padding: 80px 0;
        margin-bottom: 40px;
        text-align: center;
        border-radius: 10px;
    }
    .hero-banner h1 {
        font-weight: 700;
        margin-bottom: 20px;
    }
    .hero-banner p {
        font-size: 1.25rem;
    }
</style>

<div class="container py-5">
    <?php if (isset($logged_in) && $logged_in): ?>
        <!-- Hero Banner for Logged-in Users -->
        <div class="hero-banner shadow-sm">
            <h1 class="display-4">Welcome to Chombueng Marathon!</h1>
            <p class="lead">Discover your next challenge and join the race!</p>
            <a href="/marathon/public/runner/dashboard" class="btn btn-light btn-lg mt-3">My Dashboard</a>
        </div>

        <h2 class="text-center mb-4">Available Races</h2>
        <p class="lead text-center mb-5">Select a category and get ready to run!</p>

        <div class="row justify-content-center g-4">
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $category): ?>
                    <div class="col-md-6 col-lg-4">
                        <a href="/marathon/public/races/<?php echo htmlspecialchars($category['category_id']); ?>" class="card race-card h-100 shadow-sm text-decoration-none text-dark">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title text-primary mb-3"><?php echo htmlspecialchars($category['category_name']); ?></h5>
                                <p class="card-text">
                                    <strong>Price (Standard):</strong> 
                                    <?php 
                                        $standardPrice = $priceMap[$category['category_id']]['STANDARD'] ?? 'N/A';
                                        echo number_format($standardPrice, 2) . ' บาท';
                                    ?>
                                </p>
                                <p class="card-text">
                                    <strong>Participants:</strong> 
                                    <?php echo htmlspecialchars($participantCountMap[$category['category_id']] ?? 0); ?> คน (Paid)
                                </p>
                                <div class="mt-auto pt-3">
                                    <span class="btn btn-primary w-100 disabled">View Details</span>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <div class="alert alert-info" role="alert">
                        No race categories available at the moment.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="text-center">
            <h1 class="display-4 mb-4"><?php echo htmlspecialchars($page_title ?? 'Welcome!'); ?></h1>
            <p class="lead mb-5"><?php echo htmlspecialchars($description ?? 'Your journey starts here.'); ?></p>

            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-4">
                    <div class="d-grid gap-3">
                        <a href="/marathon/public/login" class="btn btn-primary btn-lg">
                            <i class="bi bi-box-arrow-in-right me-2"></i> Login
                        </a>
                        <a href="/marathon/public/register" class="btn btn-success btn-lg">
                            <i class="bi bi-person-add me-2"></i> Register Account
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
