<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">Runner Dashboard</h2>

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

            <?php if ($runner): ?>
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Your Profile</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>ชื่อ-นามสกุล:</strong> <?php echo htmlspecialchars($runner['first_name'] . ' ' . $runner['last_name']); ?></p>
                                <p><strong>วันเกิด:</strong> <?php echo htmlspecialchars($runner['date_of_birth']); ?></p>
                                <p><strong>เพศ:</strong> <?php echo htmlspecialchars($runner['gender']); ?></p>
                                <p><strong>เลขบัตรประชาชน:</strong> <?php echo htmlspecialchars($runner['citizen_id']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>เบอร์โทร:</strong> <?php echo htmlspecialchars($runner['phone']); ?></p>
                                <p><strong>อีเมล:</strong> <?php echo htmlspecialchars($runner['email']); ?></p>
                                <p><strong>ที่อยู่:</strong> <?php echo nl2br(htmlspecialchars($runner['address'])); ?></p>
                                <p><strong>ผู้พิการ:</strong> <?php echo $runner['is_disabled'] ? '<span class="badge bg-success">ใช่</span>' : '<span class="badge bg-secondary">ไม่ใช่</span>'; ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2 mb-4">
                    <a href="/marathon/public/runner/register" class="btn btn-success btn-lg">
                        <i class="bi bi-plus-circle"></i> สมัครแข่ง
                    </a>
                </div>

                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">รายการสมัครของฉัน</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($registrations): ?>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>ประเภทการแข่งขัน</th>
                                            <th>ประเภทนักวิ่ง</th>
                                            <th>ไซส์เสื้อ</th>
                                            <th>ราคา</th>
                                            <th>ค่าจัดส่ง</th>
                                            <th>รวม</th>
                                            <th>สถานะ</th>
                                            <th>Bib Number</th>
                                            <th>วันที่สมัคร</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 1; foreach ($registrations as $reg): ?>
                                            <tr>
                                                <td><?php echo $i++; ?></td>
                                                <td><?php echo htmlspecialchars($reg['category_name']); ?></td>
                                                <td><?php echo htmlspecialchars($reg['runner_type']); ?></td>
                                                <td><?php echo htmlspecialchars($reg['shirt_size']); ?></td>
                                                <td><?php echo number_format($reg['price'], 2); ?></td>
                                                <td><?php echo number_format($reg['shipping_price'], 2); ?> (<?php echo htmlspecialchars($reg['shipping_name']); ?>)</td>
                                                <td><strong><?php echo number_format($reg['total_amount'], 2); ?></strong></td>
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
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-center">คุณยังไม่มีรายการสมัครใดๆ</p>
                        <?php endif; ?>
                    </div>
                </div>

            <?php else: ?>
                <div class="alert alert-warning text-center" role="alert">
                    ไม่พบข้อมูลนักวิ่งของคุณ กรุณาติดต่อผู้ดูแลระบบ
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
