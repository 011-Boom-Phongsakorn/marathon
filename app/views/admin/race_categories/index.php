<div class="container-fluid mt-4">
    <h2 class="mb-4">Manage Race Categories</h2>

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
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Race Categories List</h5>
            <a href="/marathon/public/admin/race-categories/add" class="btn btn-success btn-sm">Add New Category</a>
        </div>
        <div class="card-body">
            <?php if ($categories): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Category Name</th>
                                <th>Distance (km)</th>
                                <th>Start Time</th>
                                <th>Time Limit</th>
                                <th>Giveaway Type</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $category): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($category['category_id']); ?></td>
                                    <td><?php echo htmlspecialchars($category['category_name']); ?></td>
                                    <td><?php echo htmlspecialchars($category['distance_km']); ?></td>
                                    <td><?php echo htmlspecialchars($category['start_time']); ?></td>
                                    <td><?php echo htmlspecialchars($category['time_limit']); ?></td>
                                    <td><?php echo htmlspecialchars($category['giveaway_type']); ?></td>
                                    <td>
                                        <a href="/marathon/public/admin/race-categories/edit/<?php echo htmlspecialchars($category['category_id']); ?>" class="btn btn-sm btn-warning me-2">Edit</a>
                                        <form action="/marathon/public/admin/race-categories/delete/<?php echo htmlspecialchars($category['category_id']); ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this category?');">
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-center">No race categories found.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
