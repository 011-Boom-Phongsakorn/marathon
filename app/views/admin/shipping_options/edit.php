<div class="container-fluid mt-4">
    <h2 class="mb-4">Edit Shipping Option</h2>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Shipping Option Details</h5>
        </div>
        <div class="card-body">
            <?php if ($option): ?>
                <form action="/marathon/public/admin/shipping-options/edit/<?php echo htmlspecialchars($option['option_id']); ?>" method="POST">
                    <div class="mb-3">
                        <label for="option_id" class="form-label">Option ID</label>
                        <input type="text" class="form-control" id="option_id" name="option_id" value="<?php echo htmlspecialchars($option['option_id']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="option_name" class="form-label">Option Name</label>
                        <input type="text" class="form-control" id="option_name" name="option_name" value="<?php echo htmlspecialchars($option['option_name']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Price</label>
                        <input type="number" step="0.01" class="form-control" id="price" name="price" value="<?php echo htmlspecialchars($option['price']); ?>" required>
                    </div>
                    <div class="d-flex justify-content-end">
                        <a href="/marathon/public/admin/shipping-options" class="btn btn-secondary me-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Option</button>
                    </div>
                </form>
            <?php else: ?>
                <div class="alert alert-danger" role="alert">
                    Shipping option not found.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
