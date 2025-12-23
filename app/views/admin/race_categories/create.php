<div class="container-fluid mt-4">
    <h2 class="mb-4">Add New Race Category</h2>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Category Details</h5>
        </div>
        <div class="card-body">
            <form action="/marathon/public/admin/race-categories/add" method="POST">
                <div class="mb-3">
                    <label for="category_name" class="form-label">Category Name</label>
                    <input type="text" class="form-control" id="category_name" name="category_name" required>
                </div>
                <div class="mb-3">
                    <label for="distance_km" class="form-label">Distance (km)</label>
                    <input type="number" step="0.1" class="form-control" id="distance_km" name="distance_km" required>
                </div>
                <div class="mb-3">
                    <label for="start_time" class="form-label">Start Time</label>
                    <input type="time" class="form-control" id="start_time" name="start_time" required>
                </div>
                <div class="mb-3">
                    <label for="time_limit" class="form-label">Time Limit</label>
                    <input type="text" class="form-control" id="time_limit" name="time_limit">
                    <div class="form-text">e.g., "7:00", "4 Hours"</div>
                </div>
                <div class="mb-3">
                    <label for="giveaway_type" class="form-label">Giveaway Type</label>
                    <input type="text" class="form-control" id="giveaway_type" name="giveaway_type">
                    <div class="form-text">e.g., "Finisher Shirt + Medal"</div>
                </div>
                <div class="d-flex justify-content-end">
                    <a href="/marathon/public/admin/race-categories" class="btn btn-secondary me-2">Cancel</a>
                    <button type="submit" class="btn btn-success">Add Category</button>
                </div>
            </form>
        </div>
    </div>
</div>
