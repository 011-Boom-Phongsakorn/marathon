<div class="container-fluid mt-4">
    <h2 class="mb-4">Admin Dashboard</h2>

    <div class="row">
        <!-- Total Runners Card -->
        <div class="col-md-4 mb-4">
            <div class="card text-white bg-primary shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Total Runners</h5>
                            <h1 class="display-4"><?php echo htmlspecialchars($totalRunners); ?></h1>
                        </div>
                        <i class="bi bi-person-fill display-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Registrations Card -->
        <div class="col-md-4 mb-4">
            <div class="card text-white bg-info shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Total Registrations</h5>
                            <h1 class="display-4"><?php echo htmlspecialchars($totalRegistrations); ?></h1>
                        </div>
                        <i class="bi bi-file-earmark-check-fill display-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Registrations by Status -->
        <div class="col-md-4 mb-4">
            <div class="card text-white bg-success shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Registrations by Status</h5>
                    <?php 
                        $pending = $regCountsByStatus['PENDING'] ?? 0;
                        $paid = $regCountsByStatus['PAID'] ?? 0;
                        $cancelled = $regCountsByStatus['CANCELLED'] ?? 0;
                    ?>
                    <p class="mb-0">Pending: <?php echo htmlspecialchars($pending); ?></p>
                    <p class="mb-0">Paid: <?php echo htmlspecialchars($paid); ?></p>
                    <p class="mb-0">Cancelled: <?php echo htmlspecialchars($cancelled); ?></p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Registration Status Breakdown</h5>
                </div>
                <div class="card-body">
                    <canvas id="registrationStatusChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Quick Links</h5>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        <a href="/marathon/public/admin/registrations" class="list-group-item list-group-item-action">
                            <i class="bi bi-card-checklist me-2"></i> Manage Registrations
                        </a>
                        <a href="/marathon/public/admin/runners" class="list-group-item list-group-item-action">
                            <i class="bi bi-person-lines-fill me-2"></i> Manage Runners
                        </a>
                        <a href="/marathon/public/admin/race-categories" class="list-group-item list-group-item-action">
                            <i class="bi bi-trophy me-2"></i> Manage Race Categories
                        </a>
                        <a href="/marathon/public/admin/price-rates" class="list-group-item list-group-item-action">
                            <i class="bi bi-currency-dollar me-2"></i> Manage Price Rates
                        </a>
                        <a href="/marathon/public/admin/shipping-options" class="list-group-item list-group-item-action">
                            <i class="bi bi-truck me-2"></i> Manage Shipping Options
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('registrationStatusChart');
    const regCounts = <?php echo json_encode($regCountsByStatus); ?>;

    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Pending', 'Paid', 'Cancelled'],
            datasets: [{
                label: '# of Registrations',
                data: [
                    regCounts.PENDING || 0,
                    regCounts.PAID || 0,
                    regCounts.CANCELLED || 0
                ],
                backgroundColor: [
                    'rgba(255, 193, 7, 0.8)', // Warning (Pending)
                    'rgba(40, 167, 69, 0.8)', // Success (Paid)
                    'rgba(220, 53, 69, 0.8)'  // Danger (Cancelled)
                ],
                borderColor: [
                    'rgba(255, 193, 7, 1)',
                    'rgba(40, 167, 69, 1)',
                    'rgba(220, 53, 69, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: true,
                    text: 'Registration Status Distribution'
                }
            }
        },
    });
});
</script>