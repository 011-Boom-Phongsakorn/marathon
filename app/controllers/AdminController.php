<?php

class AdminController extends Controller {
    private $runnerModel;
    private $registrationModel;
    private $raceCategoryModel;
    private $priceRateModel;
    private $shippingOptionModel;
    private $paymentModel;
    private $adminProfileModel; // New: AdminProfileModel

    public function __construct() {
        $this->runnerModel = new RunnerModel();
        $this->registrationModel = new RegistrationModel();
        $this->raceCategoryModel = new RaceCategoryModel();
        $this->priceRateModel = new PriceRateModel();
        $this->shippingOptionModel = new ShippingOptionModel();
        $this->paymentModel = new PaymentModel();
        $this->adminProfileModel = new AdminProfileModel(); // Instantiate AdminProfileModel
    }

    public function dashboard() {
        Auth::requireRole('ADMIN');

        $totalRunners = $this->runnerModel->getTotalRunners();
        $totalRegistrations = $this->registrationModel->getTotalRegistrations();
        $regCountsByStatus = $this->registrationModel->getRegistrationCountsByStatus();

        $adminProfile = $this->adminProfileModel->getAdminProfileByUserId($_SESSION['user_id']);

        $data = [
            'totalRunners' => $totalRunners,
            'totalRegistrations' => $totalRegistrations,
            'regCountsByStatus' => $regCountsByStatus,
            'adminFullName' => $adminProfile['full_name'] ?? 'Admin', // Pass admin's full name
        ];
        
        $this->render('admin/dashboard', $data, 'admin');
    }

    public function listRegistrations() {
        Auth::requireRole('ADMIN');

        $filterStatus = $_GET['status'] ?? null;
        $registrations = $this->registrationModel->getAllRegistrations($filterStatus);

        $data = [
            'registrations' => $registrations,
            'currentFilterStatus' => $filterStatus,
            'success' => $_SESSION['success'] ?? null,
            'error' => $_SESSION['error'] ?? null,
        ];
        unset($_SESSION['success'], $_SESSION['error']);

        $this->render('admin/registrations/index', $data, 'admin');
    }

    public function updateRegistration() {
        Auth::requireRole('ADMIN');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $_SESSION['error'] = 'Invalid request method.';
            header('Location: /marathon/public/admin/registrations');
            exit;
        }

        $registrationId = filter_var($_POST['registration_id'] ?? '', FILTER_VALIDATE_INT);
        $newStatus = $_POST['status'] ?? null;
        $bibNumber = $_POST['bib_number'] ?? null;
        $paymentMethod = $_POST['payment_method'] ?? 'Admin Recorded'; // New: Get payment method
        $totalAmount = filter_var($_POST['total_amount'] ?? '', FILTER_VALIDATE_FLOAT); // New: Get total amount from modal

        if (!$registrationId) {
            $_SESSION['error'] = 'Invalid registration ID.';
            header('Location: /marathon/public/admin/registrations');
            exit;
        }

        $registration = $this->registrationModel->getRegistrationById($registrationId);
        if (!$registration) {
            $_SESSION['error'] = 'Registration not found.';
            header('Location: /marathon/public/admin/registrations');
            exit;
        }

        $updateData = [];
        if ($newStatus && in_array($newStatus, ['PENDING', 'PAID', 'CANCELLED'])) {
            $updateData['payment_status'] = $newStatus;
        }
        if ($bibNumber !== null) { // Allow empty bib number
            $updateData['bib_number'] = $bibNumber;
        }

        if (empty($updateData)) {
            $_SESSION['error'] = 'No valid data provided for update.';
            header('Location: /marathon/public/admin/registrations');
            exit;
        }

        if ($this->registrationModel->updateRegistration($registrationId, $updateData)) {
            // If status changed to PAID, create payment record if not already existing
            if ($newStatus === 'PAID' && $registration['payment_status'] !== 'PAID') {
                $amount = $registration['total_amount'];
                // Use totalAmount from form if available, otherwise from DB (to be safe)
                $amountToPay = ($totalAmount !== false && $totalAmount > 0) ? $totalAmount : $amount;
                
                // Check if a payment already exists for this registration
                $existingPayments = $this->paymentModel->getPaymentsByRegistrationId($registrationId);
                if (empty($existingPayments)) {
                    if ($this->paymentModel->createPayment($registrationId, $amountToPay, $paymentMethod)) { // Pass paymentMethod
                        $_SESSION['success'] = 'Registration updated and payment record created successfully.';
                    } else {
                        $_SESSION['warning'] = 'Registration updated, but failed to create payment record.';
                    }
                } else {
                    $_SESSION['success'] = 'Registration updated successfully.';
                }
            } else {
                $_SESSION['success'] = 'Registration updated successfully.';
            }
        } else {
            $_SESSION['error'] = 'Failed to update registration.';
        }

        header('Location: /marathon/public/admin/registrations');
        exit;
    }

    // --- Race Category CRUD ---
    public function listRaceCategories() {
        Auth::requireRole('ADMIN');
        $categories = $this->raceCategoryModel->getAllCategories();
        $data = ['categories' => $categories, 'success' => $_SESSION['success'] ?? null, 'error' => $_SESSION['error'] ?? null];
        unset($_SESSION['success'], $_SESSION['error']);
        $this->render('admin/race_categories/index', $data, 'admin');
    }

    public function addRaceCategory() {
        Auth::requireRole('ADMIN');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $categoryName = trim($_POST['category_name'] ?? '');
            $distanceKm = filter_var($_POST['distance_km'] ?? '', FILTER_VALIDATE_FLOAT);
            $startTime = trim($_POST['start_time'] ?? '');
            $timeLimit = trim($_POST['time_limit'] ?? '');
            $giveawayType = trim($_POST['giveaway_type'] ?? '');

            $errors = [];
            if (empty($categoryName)) $errors[] = 'Category name is required.';
            if ($distanceKm === false || $distanceKm <= 0) $errors[] = 'Valid distance (km) is required.';
            if (empty($startTime)) $errors[] = 'Start time is required.'; // Basic validation
            // Additional validation for time formats could be added

            if (!empty($errors)) {
                $_SESSION['error'] = implode('<br>', $errors);
            } else {
                if ($this->raceCategoryModel->createCategory($categoryName, $distanceKm, $startTime, $timeLimit, $giveawayType)) {
                    $_SESSION['success'] = 'Race category added successfully.';
                } else {
                    $_SESSION['error'] = 'Failed to add race category.';
                }
            }
            header('Location: /marathon/public/admin/race-categories');
            exit;
        }
        $this->render('admin/race_categories/create', [], 'admin');
    }
    
    public function editRaceCategory($id) {
        Auth::requireRole('ADMIN');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $categoryName = trim($_POST['category_name'] ?? '');
            $distanceKm = filter_var($_POST['distance_km'] ?? '', FILTER_VALIDATE_FLOAT);
            $startTime = trim($_POST['start_time'] ?? '');
            $timeLimit = trim($_POST['time_limit'] ?? '');
            $giveawayType = trim($_POST['giveaway_type'] ?? '');

            $errors = [];
            if (empty($categoryName)) $errors[] = 'Category name is required.';
            if ($distanceKm === false || $distanceKm <= 0) $errors[] = 'Valid distance (km) is required.';
            if (empty($startTime)) $errors[] = 'Start time is required.'; // Basic validation

            if (!empty($errors)) {
                $_SESSION['error'] = implode('<br>', $errors);
            } else {
                if ($this->raceCategoryModel->updateCategory($id, $categoryName, $distanceKm, $startTime, $timeLimit, $giveawayType)) {
                    $_SESSION['success'] = 'Race category updated successfully.';
                } else {
                    $_SESSION['error'] = 'Failed to update race category.';
                }
            }
            header('Location: /marathon/public/admin/race-categories');
            exit;
        }
        $category = $this->raceCategoryModel->getCategoryById($id);
        if (!$category) {
            $_SESSION['error'] = 'Race category not found.';
            header('Location: /marathon/public/admin/race-categories');
            exit;
        }
        $this->render('admin/race_categories/edit', ['category' => $category], 'admin');
    }

    public function deleteRaceCategory($id) {
        Auth::requireRole('ADMIN');
        if ($this->raceCategoryModel->deleteCategory($id)) {
            $_SESSION['success'] = 'Race category deleted successfully.';
        } else {
            $_SESSION['error'] = 'Failed to delete race category. It might be in use.';
        }
        header('Location: /marathon/public/admin/race-categories');
        exit;
    }

    // --- Price Rate CRUD ---
    public function listPriceRates() {
        Auth::requireRole('ADMIN');
        $priceRates = $this->priceRateModel->getAllPriceRates();
        $categories = $this->raceCategoryModel->getAllCategories();
        $categoryMap = array_column($categories, 'category_name', 'category_id');
        $data = [
            'priceRates' => $priceRates, 
            'categoryMap' => $categoryMap, 
            'success' => $_SESSION['success'] ?? null, 
            'error' => $_SESSION['error'] ?? null
        ];
        unset($_SESSION['success'], $_SESSION['error']);
        $this->render('admin/price_rates/index', $data, 'admin');
    }
    
    public function addPriceRate() {
        Auth::requireRole('ADMIN');
        $categories = $this->raceCategoryModel->getAllCategories();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $categoryId = filter_var($_POST['category_id'] ?? '', FILTER_VALIDATE_INT);
            $runnerType = trim($_POST['runner_type'] ?? '');
            $price = filter_var($_POST['price'] ?? '', FILTER_VALIDATE_FLOAT);

            if (!$categoryId || empty($runnerType) || $price === false) {
                $_SESSION['error'] = 'Invalid input for price rate.';
            } else {
                if ($this->priceRateModel->createPriceRate($categoryId, $runnerType, $price)) {
                    $_SESSION['success'] = 'Price rate added successfully.';
                } else {
                    $_SESSION['error'] = 'Failed to add price rate. Possibly duplicate.';
                }
            }
            header('Location: /marathon/public/admin/price-rates');
            exit;
        }
        $this->render('admin/price_rates/create', ['categories' => $categories], 'admin');
    }

    public function editPriceRate($id) {
        Auth::requireRole('ADMIN');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $price = filter_var($_POST['price'] ?? '', FILTER_VALIDATE_FLOAT);
            if ($price === false) {
                $_SESSION['error'] = 'Invalid price.';
            } else {
                if ($this->priceRateModel->updatePriceRate($id, $price)) {
                    $_SESSION['success'] = 'Price rate updated successfully.';
                } else {
                    $_SESSION['error'] = 'Failed to update price rate.';
                }
            }
            header('Location: /marathon/public/admin/price-rates');
            exit;
        }
        $priceRate = $this->priceRateModel->getPriceRateById($id); // Needs getPriceRateById
        $categories = $this->raceCategoryModel->getAllCategories();
        if (!$priceRate) {
            $_SESSION['error'] = 'Price rate not found.';
            header('Location: /marathon/public/admin/price-rates');
            exit;
        }
        $this->render('admin/price_rates/edit', ['priceRate' => $priceRate, 'categories' => $categories], 'admin');
    }

    public function deletePriceRate($id) {
        Auth::requireRole('ADMIN');
        if ($this->priceRateModel->deletePriceRate($id)) {
            $_SESSION['success'] = 'Price rate deleted successfully.';
        } else {
            $_SESSION['error'] = 'Failed to delete price rate.';
        }
        header('Location: /marathon/public/admin/price-rates');
        exit;
    }

    // --- Shipping Option CRUD ---
    public function listShippingOptions() {
        Auth::requireRole('ADMIN');
        $options = $this->shippingOptionModel->getAllShippingOptions();
        $data = ['options' => $options, 'success' => $_SESSION['success'] ?? null, 'error' => $_SESSION['error'] ?? null];
        unset($_SESSION['success'], $_SESSION['error']);
        $this->render('admin/shipping_options/index', $data, 'admin');
    }

    public function addShippingOption() {
        Auth::requireRole('ADMIN');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $optionName = trim($_POST['option_name'] ?? '');
            $price = filter_var($_POST['price'] ?? '', FILTER_VALIDATE_FLOAT);
            if (empty($optionName) || $price === false) {
                $_SESSION['error'] = 'Invalid input for shipping option.';
            } else {
                if ($this->shippingOptionModel->createShippingOption($optionName, $price)) {
                    $_SESSION['success'] = 'Shipping option added successfully.';
                } else {
                    $_SESSION['error'] = 'Failed to add shipping option. Possibly duplicate.';
                }
            }
            header('Location: /marathon/public/admin/shipping-options');
            exit;
        }
        $this->render('admin/shipping_options/create', [], 'admin');
    }

    public function editShippingOption($id) {
        Auth::requireRole('ADMIN');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $optionName = trim($_POST['option_name'] ?? '');
            $price = filter_var($_POST['price'] ?? '', FILTER_VALIDATE_FLOAT);
            if (empty($optionName) || $price === false) {
                $_SESSION['error'] = 'Invalid input for shipping option.';
            } else {
                if ($this->shippingOptionModel->updateShippingOption($id, $optionName, $price)) {
                    $_SESSION['success'] = 'Shipping option updated successfully.';
                } else {
                    $_SESSION['error'] = 'Failed to update shipping option.';
                }
            }
            header('Location: /marathon/public/admin/shipping-options');
            exit;
        }
        $option = $this->shippingOptionModel->getShippingOptionById($id);
        if (!$option) {
            $_SESSION['error'] = 'Shipping option not found.';
            header('Location: /marathon/public/admin/shipping-options');
            exit;
        }
        $this->render('admin/shipping_options/edit', ['option' => $option], 'admin');
    }

    public function deleteShippingOption($id) {
        Auth::requireRole('ADMIN');
        if ($this->shippingOptionModel->deleteShippingOption($id)) {
            $_SESSION['success'] = 'Shipping option deleted successfully.';
        } else {
            $_SESSION['error'] = 'Failed to delete shipping option. It might be in use.';
        }
        header('Location: /marathon/public/admin/shipping-options');
        exit;
    }

    // --- Runner Management ---
    public function listRunners() {
        Auth::requireRole('ADMIN');
        $runners = $this->runnerModel->getAllRunners();
        $data = ['runners' => $runners, 'success' => $_SESSION['success'] ?? null, 'error' => $_SESSION['error'] ?? null];
        unset($_SESSION['success'], $_SESSION['error']);
        $this->render('admin/runners/index', $data, 'admin');
    }

    public function viewRunner($id) {
        Auth::requireRole('ADMIN');
        $runner = $this->runnerModel->getRunnerById($id);
        if (!$runner) {
            $_SESSION['error'] = 'Runner not found.';
            header('Location: /marathon/public/admin/runners');
            exit;
        }
        $data = ['runner' => $runner];
        $this->render('admin/runners/show', $data, 'admin');
    }
}
