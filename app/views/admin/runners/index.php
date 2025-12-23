<div class="container-fluid mt-4">
    <h2 class="mb-4">Manage Runners</h2>

    <?php if (isset($success) && $success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($success); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($error) && $error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($error); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">All Runners</h5>
        </div>
        <div class="card-body">
            <?php if ($runners): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Gender</th>
                                <th>DOB</th>
                                <th>Phone</th>
                                <th>Disabled</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($runners as $runner): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($runner['runner_id']); ?></td>
                                    <td><?php echo htmlspecialchars($runner['first_name'] . ' ' . $runner['last_name']); ?></td>
                                    <td><?php echo htmlspecialchars($runner['email']); ?></td>
                                    <td><?php echo htmlspecialchars($runner['gender']); ?></td>
                                    <td><?php echo htmlspecialchars($runner['date_of_birth']); ?></td>
                                    <td><?php echo htmlspecialchars($runner['phone']); ?></td>
                                    <td>
                                        <?php if ($runner['is_disabled']): ?>
                                            <span class="badge bg-success">Yes</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">No</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="/marathon/public/admin/runners/<?php echo htmlspecialchars($runner['runner_id']); ?>" class="btn btn-sm btn-info">View</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-center">No runners found.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
