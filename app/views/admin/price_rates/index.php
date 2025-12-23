<div class="container-fluid mt-4">
    <h2 class="mb-4">Manage Price Rates</h2>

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
            <h5 class="mb-0">Price Rates List</h5>
            <a href="/marathon/public/admin/price-rates/add" class="btn btn-success btn-sm">Add New Price Rate</a>
        </div>
        <div class="card-body">
            <?php if ($priceRates): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Race Category</th>
                                <th>Runner Type</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($priceRates as $rate): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($rate['price_rate_id']); ?></td>
                                    <td><?php echo htmlspecialchars($rate['category_name']); ?></td>
                                    <td><?php echo htmlspecialchars($rate['runner_type']); ?></td>
                                    <td><?php echo number_format($rate['price'], 2); ?></td>
                                    <td>
                                        <a href="/marathon/public/admin/price-rates/edit/<?php echo htmlspecialchars($rate['price_rate_id']); ?>" class="btn btn-sm btn-warning me-2">Edit</a>
                                        <form action="/marathon/public/admin/price-rates/delete/<?php echo htmlspecialchars($rate['price_rate_id']); ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this price rate?');">
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-center">No price rates found.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
