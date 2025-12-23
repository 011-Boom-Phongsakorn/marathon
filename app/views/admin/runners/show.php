<div class="container-fluid mt-4">
    <h2 class="mb-4">Runner Profile</h2>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Details for <?php echo htmlspecialchars($runner['first_name'] . ' ' . $runner['last_name']); ?></h5>
            <a href="/marathon/public/admin/runners" class="btn btn-sm btn-light"><i class="bi bi-arrow-left"></i> Back to Runners</a>
        </div>
        <div class="card-body">
            <?php if ($runner): ?>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Runner ID:</strong> <?php echo htmlspecialchars($runner['runner_id']); ?></p>
                        <p><strong>User ID:</strong> <?php echo htmlspecialchars($runner['user_id']); ?></p>
                        <p><strong>First Name:</strong> <?php echo htmlspecialchars($runner['first_name']); ?></p>
                        <p><strong>Last Name:</strong> <?php echo htmlspecialchars($runner['last_name']); ?></p>
                        <p><strong>Date of Birth:</strong> <?php echo htmlspecialchars($runner['date_of_birth']); ?></p>
                        <p><strong>Gender:</strong> <?php echo htmlspecialchars($runner['gender']); ?></p>
                        <p><strong>Citizen ID:</strong> <?php echo htmlspecialchars($runner['citizen_id'] ?? '-'); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Phone:</strong> <?php echo htmlspecialchars($runner['phone']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($runner['email']); ?></p>
                        <p><strong>Address:</strong> <?php echo nl2br(htmlspecialchars($runner['address'] ?? '-')); ?></p>
                        <p><strong>Is Disabled:</strong> 
                            <?php if ($runner['is_disabled']): ?>
                                <span class="badge bg-success">Yes</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">No</span>
                            <?php endif; ?>
                        </p>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-danger" role="alert">
                    Runner profile not found.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
