<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-people me-2"></i>รายชื่อผู้สมัคร: <?php echo htmlspecialchars($category['category_name']); ?></h5>
                </div>
                <div class="card-body">
                    <?php if (isset($error) && $error): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <form action="" method="GET" class="mb-4">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="ค้นหาชื่อผู้สมัคร..." name="search" value="<?php echo htmlspecialchars($searchTerm ?? ''); ?>">
                            <button class="btn btn-outline-secondary" type="submit">ค้นหา</button>
                            <?php if (!empty($searchTerm)): ?>
                                <a href="/marathon/public/race/participants/<?php echo htmlspecialchars($category['category_id']); ?>" class="btn btn-outline-danger">ล้าง</a>
                            <?php endif; ?>
                        </div>
                    </form>

                    <?php if (empty($participants)): ?>
                        <div class="alert alert-info text-center" role="alert">
                            ยังไม่มีผู้สมัครที่ชำระเงินแล้วสำหรับประเภทการแข่งขันนี้
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>ชื่อ-นามสกุล</th>
                                        <th>เพศ</th>
                                        <th>กลุ่มอายุ</th>
                                        <th>ประเภทนักวิ่ง</th>
                                        <th>ขนาดเสื้อ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1; foreach ($participants as $participant): ?>
                                        <tr>
                                            <td><?php echo $i++; ?></td>
                                            <td><?php echo htmlspecialchars($participant['runner_name']); ?></td>
                                            <td><?php echo htmlspecialchars($participant['runner_gender']); ?></td>
                                            <td><?php echo htmlspecialchars($participant['age_group_label']); ?></td>
                                            <td><?php echo htmlspecialchars($participant['runner_type']); ?></td>
                                            <td><?php echo htmlspecialchars($participant['shirt_size']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="text-center mt-3">
                <a href="/marathon/public/race/<?php echo htmlspecialchars($category['category_id']); ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>กลับไปหน้ารายละเอียดการแข่งขัน
                </a>
            </div>
        </div>
    </div>
</div>
