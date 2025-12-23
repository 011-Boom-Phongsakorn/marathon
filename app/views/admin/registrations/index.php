<div class="container-fluid mt-4">
    <h2 class="mb-4">Manage Registrations</h2>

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
    
    <?php if (isset($warning) && $warning): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($warning); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">All Registrations</h5>
        </div>
        <div class="card-body">
            <div class="mb-3 d-flex justify-content-end">
                <div class="btn-group" role="group" aria-label="Filter by Status">
                    <a href="/marathon/public/admin/registrations" class="btn btn-outline-primary <?php echo is_null($currentFilterStatus) ? 'active' : ''; ?>">All</a>
                    <a href="/marathon/public/admin/registrations?status=PENDING" class="btn btn-outline-warning <?php echo ($currentFilterStatus == 'PENDING') ? 'active' : ''; ?>">Pending</a>
                    <a href="/marathon/public/admin/registrations?status=PAID" class="btn btn-outline-success <?php echo ($currentFilterStatus == 'PAID') ? 'active' : ''; ?>">Paid</a>
                    <a href="/marathon/public/admin/registrations?status=CANCELLED" class="btn btn-outline-danger <?php echo ($currentFilterStatus == 'CANCELLED') ? 'active' : ''; ?>">Cancelled</a>
                </div>
            </div>

            <?php if ($registrations): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Reg ID</th>
                                <th>Runner Name</th>
                                <th>Runner Email</th>
                                <th>Category</th>
                                <th>Type</th>
                                <th>Shirt Size</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Bib</th>
                                <th>Reg Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($registrations as $reg): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($reg['registration_id']); ?></td>
                                    <td><?php echo htmlspecialchars($reg['runner_full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($reg['runner_email']); ?></td>
                                    <td><?php echo htmlspecialchars($reg['category_name']); ?></td>
                                    <td><?php echo htmlspecialchars($reg['runner_type']); ?></td>
                                    <td><?php echo htmlspecialchars($reg['shirt_size']); ?></td>
                                    <td><?php echo number_format($reg['total_amount'], 2); ?></td>
                                    <td>
                                        <?php
                                            $statusClass = '';
                                            switch ($reg['payment_status']) {
                                                case 'PAID': $statusClass = 'bg-success'; break;
                                                case 'PENDING': $statusClass = 'bg-warning text-dark'; break;
                                                case 'CANCELLED': $statusClass = 'bg-danger'; break;
                                                default: $statusClass = 'bg-secondary'; break;
                                            }
                                        ?>
                                        <span class="badge <?php echo $statusClass; ?>"><?php echo htmlspecialchars($reg['payment_status']); ?></span>
                                    </td>
                                    <td><?php echo htmlspecialchars($reg['bib_number'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars((new DateTime($reg['registration_date']))->format('Y-m-d H:i')); ?></td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editRegistrationModal"
                                            data-registration-id="<?php echo htmlspecialchars($reg['registration_id']); ?>"
                                            data-current-status="<?php echo htmlspecialchars($reg['payment_status']); ?>"
                                            data-bib-number="<?php echo htmlspecialchars($reg['bib_number'] ?? ''); ?>"
                                            data-total-amount="<?php echo htmlspecialchars($reg['total_amount']); ?>">
                                            Edit
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-center">No registrations found <?php echo $currentFilterStatus ? 'with status ' . htmlspecialchars($currentFilterStatus) : ''; ?>.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Edit Registration Modal -->
<div class="modal fade" id="editRegistrationModal" tabindex="-1" aria-labelledby="editRegistrationModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editRegistrationModalLabel">Edit Registration</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/marathon/public/admin/registrations/update" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="registration_id" id="modalRegistrationId">
                    <input type="hidden" name="total_amount" id="modalTotalAmount">
                    <div class="mb-3">
                        <label for="modalStatus" class="form-label">Payment Status</label>
                        <select class="form-select" id="modalStatus" name="status">
                            <option value="PENDING">PENDING</option>
                            <option value="PAID">PAID</option>
                            <option value="CANCELLED">CANCELLED</option>
                        </select>
                    </div>
                    <div class="mb-3" id="paymentMethodGroup" style="display: none;">
                        <label for="modalPaymentMethod" class="form-label">Payment Method</label>
                        <select class="form-select" id="modalPaymentMethod" name="payment_method">
                            <option value="Admin Recorded">Admin Recorded</option>
                            <option value="CREDIT_CARD">Credit Card</option>
                            <option value="QR">QR Payment</option>
                            <option value="TRANSFER">Bank Transfer</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="modalBibNumber" class="form-label">Bib Number</label>
                        <input type="text" class="form-control" id="modalBibNumber" name="bib_number">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const editRegistrationModal = document.getElementById('editRegistrationModal');
        const modalStatus = editRegistrationModal.querySelector('#modalStatus');
        const paymentMethodGroup = document.getElementById('paymentMethodGroup');
        const modalTotalAmount = document.getElementById('modalTotalAmount'); // New

        function togglePaymentMethodVisibility() {
            if (modalStatus.value === 'PAID') {
                paymentMethodGroup.style.display = 'block';
            } else {
                paymentMethodGroup.style.display = 'none';
            }
        }

        editRegistrationModal.addEventListener('show.bs.modal', function (event) {
            // Button that triggered the modal
            const button = event.relatedTarget; 
            // Extract info from data-bs-* attributes
            const registrationId = button.getAttribute('data-registration-id');
            const currentStatus = button.getAttribute('data-current-status');
            const bibNumber = button.getAttribute('data-bib-number');
            const totalAmount = button.getAttribute('data-total-amount'); // New

            // Update the modal's content.
            const modalRegistrationId = editRegistrationModal.querySelector('#modalRegistrationId');
            const modalBibNumber = editRegistrationModal.querySelector('#modalBibNumber');

            modalRegistrationId.value = registrationId;
            modalStatus.value = currentStatus;
            modalBibNumber.value = bibNumber;
            modalTotalAmount.value = totalAmount; // Set total amount

            togglePaymentMethodVisibility(); // Set initial visibility
        });

        modalStatus.addEventListener('change', togglePaymentMethodVisibility); // Listen for status changes
    });
</script>
