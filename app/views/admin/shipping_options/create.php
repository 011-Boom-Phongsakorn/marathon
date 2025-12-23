<div class="container-fluid mt-4">
    <h2 class="mb-4">Add New Shipping Option</h2>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Shipping Option Details</h5>
        </div>
        <div class="card-body">
            <form action="/marathon/public/admin/shipping-options/add" method="POST">
                <div class="mb-3">
                    <label for="option_name" class="form-label">Option Name</label>
                    <input type="text" class="form-control" id="option_name" name="option_name" required>
                </div>
                <div class="mb-3">
                    <label for="price" class="form-label">Price</label>
                    <input type="number" step="0.01" class="form-control" id="price" name="price" required>
                </div>
                <div class="d-flex justify-content-end">
                    <a href="/marathon/public/admin/shipping-options" class="btn btn-secondary me-2">Cancel</a>
                    <button type="submit" class="btn btn-success">Add Shipping Option</button>
                </div>
            </form>
        </div>
    </div>
</div>
