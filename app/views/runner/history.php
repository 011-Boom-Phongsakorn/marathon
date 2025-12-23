<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-list-ul me-2"></i>ประวัติการสมัครเข้าร่วมการแข่งขัน</h5>
                </div>
                <div class="card-body">
                    <?php if (isset($success) && $success): ?>
                        <div class="alert alert-success" role="alert">
                            <?php echo htmlspecialchars($success); ?>
                        </div>
                    <?php endif; ?>
                    <?php if (isset($error) && $error): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (empty($registrations)): ?>
                        <div class="alert alert-info text-center" role="alert">
                            คุณยังไม่มีประวัติการสมัครเข้าร่วมการแข่งขัน
                            <p class="mt-2"><a href="/marathon/public/runner/register" class="btn btn-primary">สมัครเข้าร่วมการแข่งขันเดี๋ยวนี้!</a></p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>ประเภทการแข่งขัน</th>
                                        <th>กลุ่มอายุ</th>
                                        <th>ประเภทนักวิ่ง</th>
                                        <th>ขนาดเสื้อ</th>
                                        <th>ราคา</th>
                                        <th>ค่าจัดส่ง</th>
                                        <th>ยอดรวม</th>
                                        <th>สถานะการชำระเงิน</th>
                                        <th>วันที่สมัคร</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1; foreach ($registrations as $reg): ?>
                                        <tr>
                                            <td><?php echo $i++; ?></td>
                                            <td><?php echo htmlspecialchars($reg['category_name']); ?></td>
                                            <td><?php echo htmlspecialchars($reg['age_group_label']); ?> (<?php echo htmlspecialchars($reg['age_group_gender']); ?>)</td>
                                            <td><?php echo htmlspecialchars($reg['runner_type']); ?></td>
                                            <td><?php echo htmlspecialchars($reg['shirt_size']); ?></td>
                                            <td><?php echo number_format($reg['price'], 2); ?></td>
                                            <td><?php echo number_format($reg['shipping_price'], 2); ?></td>
                                            <td><?php echo number_format($reg['total_amount'], 2); ?></td>
                                            <td>
                                                <?php
                                                    $statusClass = '';
                                                    switch ($reg['payment_status']) {
                                                        case 'PENDING': $statusClass = 'badge bg-warning text-dark'; break;
                                                        case 'PAID': $statusClass = 'badge bg-success'; break;
                                                        case 'CANCELLED': $statusClass = 'badge bg-danger'; break;
                                                        default: $statusClass = 'badge bg-secondary'; break;
                                                    }
                                                ?>
                                                <span class="<?php echo $statusClass; ?>"><?php echo htmlspecialchars($reg['payment_status']); ?></span>
                                            </td>
                                            <td><?php echo (new DateTime($reg['registration_date']))->format('Y-m-d H:i'); ?></td>
                                            <td>
                                                <!-- Add action buttons here if needed, e.g., view details, cancel -->
                                                <a href="/marathon/public/runner/registration/<?php echo $reg['registration_id']; ?>" class="btn btn-info btn-sm me-1" title="View Details"><i class="bi bi-eye"></i></a>
                                                <!-- Example: if status is PENDING, allow payment -->
                                                <?php if ($reg['payment_status'] === 'PENDING'): ?>
                                                    <a href="/marathon/public/payment/process/<?php echo $reg['registration_id']; ?>" class="btn btn-success btn-sm" title="Make Payment"><i class="bi bi-credit-card"></i></a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
