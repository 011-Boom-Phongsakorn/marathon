<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <?php if (isset($error) && $error): ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($category): ?>
                <div class="card shadow-sm mb-5">
                    <div class="card-header bg-primary text-white">
                        <h1 class="card-title mb-0"><?php echo htmlspecialchars($category['category_name']); ?> Marathon</h1>
                    </div>
                    <div class="card-body">
                        <p class="card-text lead">
                            Get ready for an exhilarating experience! The <?php echo htmlspecialchars($category['category_name']); ?> Marathon is designed for runners of all levels, offering a challenging yet rewarding course.
                        </p>
                        <hr>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5>Current Participants:</h5>
                                <p class="fs-4 text-primary">
                                    <?php echo htmlspecialchars($participantCount); ?> <small class="text-muted">คน (Paid)</small>
                                    <?php if ($participantCount > 0): ?>
                                        <a href="/marathon/public/race/participants/<?php echo htmlspecialchars($category['category_id']); ?>" class="btn btn-sm btn-outline-primary ms-2">
                                            <i class="bi bi-people me-1"></i> ดูรายชื่อผู้สมัคร
                                        </a>
                                    <?php endif; ?>
                                </p>
                                <h5>Distance:</h5>
                                <p class="fs-5"><?php echo htmlspecialchars($category['distance_km']); ?> km</p>
                            </div>
                            <div class="col-md-6">
                                <h5>Start Time:</h5>
                                <p class="fs-5"><?php echo htmlspecialchars((new DateTime($category['start_time']))->format('H:i')); ?></p>
                                <h5>Time Limit:</h5>
                                <p class="fs-5"><?php echo htmlspecialchars($category['time_limit']); ?></p>
                                <h5>Giveaway:</h5>
                                <p class="fs-5"><?php echo htmlspecialchars($category['giveaway_type']); ?></p>
                            </div>
                        </div>

                        <h4 class="mb-3">Price Rates</h4>
                        <?php if (!empty($priceRates)): ?>
                            <div class="table-responsive mb-4">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Runner Type</th>
                                            <th>Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($priceRates as $rate): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($rate['runner_type']); ?></td>
                                                <td><?php echo number_format($rate['price'], 2); ?> บาท</td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning">No price rates defined for this category.</div>
                        <?php endif; ?>

                        <div class="d-grid mt-4">
                            <a href="/marathon/public/runner/register?category_id=<?php echo htmlspecialchars($category['category_id']); ?>" class="btn btn-success btn-lg">
                                <i class="bi bi-person-fill-add me-2"></i> สมัครการแข่งขันนี้!
                            </a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-danger text-center" role="alert">
                    Race category details not found.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
