<div class="container-fluid mt-4">
    <h2 class="mb-4">Manage Shipping Options</h2>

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
            <h5 class="mb-0">Shipping Options List</h5>
            <a href="/marathon/public/admin/shipping-options/add" class="btn btn-success btn-sm">Add New Shipping Option</a>
        </div>
        <div class="card-body">
            <?php if ($options): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Option Name</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($options as $option): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($option['option_id']); ?></td>
                                    <td><?php echo htmlspecialchars($option['option_name']); ?></td>
                                    <td><?php echo number_format($option['price'], 2); ?></td>
                                    <td>
                                        <a href="/marathon/public/admin/shipping-options/edit/<?php echo htmlspecialchars($option['option_id']); ?>" class="btn btn-sm btn-warning me-2">Edit</a>
                                        <form action="/marathon/public/admin/shipping-options/delete/<?php echo htmlspecialchars($option['option_id']); ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this shipping option?');">
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-center">No shipping options found.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
