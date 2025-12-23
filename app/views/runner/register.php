<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">สมัครเข้าร่วมการแข่งขัน</h5>
                </div>
                <div class="card-body">
                    <?php if (isset($error) && $error): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <form action="/marathon/public/runner/register" method="POST" id="registrationForm">
                        <div class="mb-3">
                            <label for="race_category" class="form-label">ประเภทการแข่งขัน <span class="text-danger">*</span></label>
                            <select class="form-select" id="race_category" name="race_category" required>
                                <option value="">เลือกประเภทการแข่งขัน</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo htmlspecialchars($category['category_id']); ?>"
                                        <?php echo (isset($preselectedCategoryId) && $preselectedCategoryId == $category['category_id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category['category_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="runner_type" class="form-label">ประเภทนักวิ่ง <span class="text-danger">*</span></label>
                            <select class="form-select" id="runner_type" name="runner_type" required>
                                <option value="">เลือกประเภทนักวิ่ง</option>
                                <option value="STANDARD" selected>STANDARD</option>
                                <?php
                                    // Calculate age to suggest SENIOR_70_PLUS
                                    $dob = new DateTime($runner['date_of_birth']);
                                    $today = new DateTime();
                                    $age = $today->diff($dob)->y;
                                    $isSeniorEligible = ($age >= 70);
                                ?>
                                <option value="SENIOR_70_PLUS" <?php echo $isSeniorEligible ? '' : 'disabled'; ?> title="<?php echo $isSeniorEligible ? '' : 'คุณยังไม่เข้าเกณฑ์อายุ 70 ปี'; ?>">
                                    SENIOR_70_PLUS (อายุ <?php echo $age; ?> ปี)
                                </option>
                                <option value="DISABLED" <?php echo $runner['is_disabled'] ? '' : 'disabled'; ?> title="<?php echo $runner['is_disabled'] ? '' : 'คุณไม่ได้ระบุว่าเป็นผู้พิการ'; ?>">
                                    DISABLED
                                </option>
                            </select>
                            <?php if (!$runner['is_disabled']): ?>
                                <div class="form-text text-warning">
                                    หากคุณเป็นผู้พิการและต้องการเลือกประเภท DISABLED โปรดแก้ไขข้อมูลส่วนตัวของคุณ
                                </div>
                            <?php endif; ?>
                            <?php if (!$isSeniorEligible): ?>
                                <div class="form-text text-warning">
                                    หากคุณต้องการเลือกประเภท SENIOR_70_PLUS คุณต้องมีอายุ 70 ปีขึ้นไป (ปัจจุบันอายุ <?php echo $age; ?> ปี)
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="age_group" class="form-label">กลุ่มอายุ <span class="text-danger">*</span></label>
                            <select class="form-select" id="age_group" name="age_group" required>
                                <option value="">เลือกกลุ่มอายุ</option>
                                <!-- Options will be dynamically loaded by JavaScript -->
                            </select>
                            <div class="form-text">กลุ่มอายุที่เหมาะสมกับอายุและเพศของคุณจะปรากฏขึ้นหลังเลือกประเภทการแข่งขัน</div>
                        </div>

                        <div class="mb-3">
                            <label for="shipping_option" class="form-label">ตัวเลือกการจัดส่ง <span class="text-danger">*</span></label>
                            <select class="form-select" id="shipping_option" name="shipping_option" required>
                                <option value="">เลือกตัวเลือกการจัดส่ง</option>
                                <?php foreach ($shippingOptions as $option): ?>
                                    <option value="<?php echo htmlspecialchars($option['option_id']); ?>">
                                        <?php echo htmlspecialchars($option['option_name']); ?> (<?php echo number_format($option['price'], 2); ?> บาท)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="shirt_size" class="form-label">ขนาดเสื้อ <span class="text-danger">*</span></label>
                            <select class="form-select" id="shirt_size" name="shirt_size" required>
                                <option value="">เลือกขนาดเสื้อ</option>
                                <option value="S">S</option>
                                <option value="M">M</option>
                                <option value="L">L</option>
                                <option value="XL">XL</option>
                                <option value="2XL">2XL</option>
                            </select>
                        </div>

                        <div class="mb-4 p-3 border rounded bg-light">
                            <h5 class="mb-3 text-primary">สรุปยอดค่าใช้จ่าย</h5>
                            <div class="d-flex justify-content-between mb-2">
                                <span>ค่าสมัคร (Race Price):</span>
                                <span id="displayRacePrice">0.00 บาท</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>ค่าจัดส่ง (Shipping Price):</span>
                                <span id="displayShippingPrice">0.00 บาท</span>
                            </div>
                            <hr class="my-2">
                            <div class="d-flex justify-content-between fw-bold fs-5">
                                <span>ยอดรวมทั้งหมด (Total):</span>
                                <span id="totalAmountDisplay">0.00 บาท</span>
                            </div>
                            <input type="hidden" id="calculatedPrice" name="calculated_price" value="0.00">
                            <input type="hidden" id="calculatedShipping" name="calculated_shipping" value="0.00">
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="/marathon/public/runner/dashboard" class="btn btn-secondary">ยกเลิก</a>
                            <button type="submit" class="btn btn-success">ยืนยันการสมัคร</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const raceCategorySelect = document.getElementById('race_category');
        const runnerTypeSelect = document.getElementById('runner_type');
        const ageGroupSelect = document.getElementById('age_group');
        const shippingOptionSelect = document.getElementById('shipping_option');
        const displayRacePrice = document.getElementById('displayRacePrice');
        const displayShippingPrice = document.getElementById('displayShippingPrice');
        const totalAmountDisplay = document.getElementById('totalAmountDisplay');
        const calculatedPriceInput = document.getElementById('calculatedPrice');
        const calculatedShippingInput = document.getElementById('calculatedShipping');

        const priceMap = <?php echo $priceMapJson; ?>;
        const shippingPriceMap = <?php echo $shippingPriceMapJson; ?>;
        const allAgeGroups = <?php echo $ageGroupMapJson; ?>;
        const runnerAge = <?php echo json_encode($runnerAge); ?>;
        const runnerGender = <?php echo json_encode(strtoupper(substr($runner['gender'], 0, 1))); ?>;

        function calculateTotal() {
            const selectedCategoryId = raceCategorySelect.value;
            const selectedRunnerType = runnerTypeSelect.value;
            const selectedShippingId = shippingOptionSelect.value;

            let price = 0;
            let shippingPrice = 0;
            let total = 0;

            if (selectedCategoryId && selectedRunnerType) {
                if (priceMap[selectedCategoryId] && priceMap[selectedCategoryId][selectedRunnerType]) {
                    price = parseFloat(priceMap[selectedCategoryId][selectedRunnerType]);
                }
            }

            if (selectedShippingId) {
                if (shippingPriceMap[selectedShippingId]) {
                    shippingPrice = parseFloat(shippingPriceMap[selectedShippingId]);
                }
            }

            total = price + shippingPrice;
            displayRacePrice.textContent = price.toFixed(2) + ' บาท';
            displayShippingPrice.textContent = shippingPrice.toFixed(2) + ' บาท';
            totalAmountDisplay.textContent = total.toFixed(2) + ' บาท';
            calculatedPriceInput.value = price.toFixed(2);
            calculatedShippingInput.value = shippingPrice.toFixed(2);
        }

        function populateAgeGroups() {
            const selectedCategoryId = raceCategorySelect.value;
            ageGroupSelect.innerHTML = '<option value="">เลือกกลุ่มอายุ</option>';

            if (selectedCategoryId && allAgeGroups[selectedCategoryId] && allAgeGroups[selectedCategoryId][runnerGender]) {
                const availableAgeGroups = allAgeGroups[selectedCategoryId][runnerGender];
                availableAgeGroups.forEach(group => {
                    if (runnerAge >= group.min_age && runnerAge <= group.max_age) {
                        const option = document.createElement('option');
                        option.value = group.group_id;
                        option.textContent = group.label + ' (' + group.min_age + '-' + group.max_age + ' ปี)';
                        ageGroupSelect.appendChild(option);
                    }
                });
            }
            if (ageGroupSelect.options.length === 2) {
                ageGroupSelect.selectedIndex = 1;
            }
            ageGroupSelect.dispatchEvent(new Event('change'));
        }

        raceCategorySelect.addEventListener('change', function() {
            populateAgeGroups();
            calculateTotal();
        });
        runnerTypeSelect.addEventListener('change', calculateTotal);
        shippingOptionSelect.addEventListener('change', calculateTotal);
        ageGroupSelect.addEventListener('change', function() {
            // Age group selection does not affect price, but it's part of the form data
        });


        populateAgeGroups();
        calculateTotal();
    });
</script>
