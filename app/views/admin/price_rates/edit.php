<div class="container-fluid mt-4">
    <h2 class="mb-4">Edit Price Rate</h2>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Price Rate Details</h5>
        </div>
        <div class="card-body">
            <?php if ($priceRate): ?>
                <form action="/marathon/public/admin/price-rates/edit/<?php echo htmlspecialchars($priceRate['price_rate_id']); ?>" method="POST">
                    <div class="mb-3">
                        <label for="price_rate_id" class="form-label">Price Rate ID</label>
                        <input type="text" class="form-control" id="price_rate_id" name="price_rate_id" value="<?php echo htmlspecialchars($priceRate['price_rate_id']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="category_name" class="form-label">Race Category</label>
                        <input type="text" class="form-control" id="category_name" name="category_name" value="<?php echo htmlspecialchars($categoryMap[$priceRate['category_id']] ?? 'N/A'); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="runner_type" class="form-label">Runner Type</label>
                        <input type="text" class="form-control" id="runner_type" name="runner_type" value="<?php echo htmlspecialchars($priceRate['runner_type']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Price</label>
                        <input type="number" step="0.01" class="form-control" id="price" name="price" value="<?php echo htmlspecialchars($priceRate['price']); ?>" required>
                    </div>
                    <div class="d-flex justify-content-end">
                        <a href="/marathon/public/admin/price-rates" class="btn btn-secondary me-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Price Rate</button>
                    </div>
                </form>
            <?php else: ?>
                <div class="alert alert-danger" role="alert">
                    Price rate not found.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
