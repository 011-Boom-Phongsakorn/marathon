<div class="container-fluid mt-4">
    <h2 class="mb-4">Add New Price Rate</h2>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Price Rate Details</h5>
        </div>
        <div class="card-body">
            <form action="/marathon/public/admin/price-rates/add" method="POST">
                <div class="mb-3">
                    <label for="category_id" class="form-label">Race Category</label>
                    <select class="form-select" id="category_id" name="category_id" required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo htmlspecialchars($category['category_id']); ?>">
                                <?php echo htmlspecialchars($category['category_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="runner_type" class="form-label">Runner Type</label>
                    <select class="form-select" id="runner_type" name="runner_type" required>
                        <option value="">Select Runner Type</option>
                        <option value="STANDARD">STANDARD</option>
                        <option value="SENIOR_70_PLUS">SENIOR_70_PLUS</option>
                        <option value="DISABLED">DISABLED</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="price" class="form-label">Price</label>
                    <input type="number" step="0.01" class="form-control" id="price" name="price" required>
                </div>
                <div class="d-flex justify-content-end">
                    <a href="/marathon/public/admin/price-rates" class="btn btn-secondary me-2">Cancel</a>
                    <button type="submit" class="btn btn-success">Add Price Rate</button>
                </div>
            </form>
        </div>
    </div>
</div>
