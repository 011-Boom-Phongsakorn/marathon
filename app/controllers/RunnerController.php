<?php

class RunnerController extends Controller {
    private $runnerModel;
    private $raceCategoryModel;
    private $priceRateModel;
    private $shippingOptionModel;
    private $registrationModel;
    private $userModel;
    private $ageGroupModel; // New: AgeGroupModel

    public function __construct() {
        $this->runnerModel = new RunnerModel();
        $this->raceCategoryModel = new RaceCategoryModel();
        $this->priceRateModel = new PriceRateModel();
        $this->shippingOptionModel = new ShippingOptionModel();
        $this->registrationModel = new RegistrationModel();
        $this->userModel = new User();
        $this->ageGroupModel = new AgeGroupModel(); // Instantiate AgeGroupModel
    }

    public function dashboard() {
        Auth::requireLogin();
        Auth::requireRole('RUNNER');

        $userId = $_SESSION['user_id'];
        $runner = $this->runnerModel->getRunnerByUserId($userId);

        if (!$runner) {
            $_SESSION['error'] = 'Runner profile not found. Please contact support.';
            header('Location: /marathon/public/logout');
            exit;
        }

        $registrations = $this->registrationModel->getRegistrationsByRunnerId($runner['runner_id']);

        $data = [
            'runner' => $runner,
            'registrations' => $registrations,
            'success' => $_SESSION['success'] ?? null,
            'error' => $_SESSION['error'] ?? null,
        ];
        unset($_SESSION['success'], $_SESSION['error']);

        $this->render('runner/dashboard', $data, 'main');
    }

    public function showRegistrationForm() {
        Auth::requireLogin();
        Auth::requireRole('RUNNER');

        $userId = $_SESSION['user_id'];
        $runner = $this->runnerModel->getRunnerByUserId($userId);

        if (!$runner) {
            $_SESSION['error'] = 'Runner profile not found. Cannot register. Please contact support.';
            header('Location: /marathon/public/runner/dashboard');
            exit;
        }

        $categories = $this->raceCategoryModel->getAllCategories();
        $shippingOptions = $this->shippingOptionModel->getAllShippingOptions();
        $allPriceRates = $this->priceRateModel->getAllPriceRates();
        
        $priceMap = [];
        foreach ($allPriceRates as $rate) {
            $priceMap[$rate['category_id']][$rate['runner_type']] = $rate['price'];
        }

        $shippingPriceMap = [];
        foreach ($shippingOptions as $option) {
            $shippingPriceMap[$option['option_id']] = $option['price'];
        }

        // Calculate runner's age
        $dob = new DateTime($runner['date_of_birth']);
        $today = new DateTime();
        $runnerAge = $today->diff($dob)->y;
        $runnerGender = $runner['gender']; // 'Male' or 'Female'

        // Fetch all age groups for client-side filtering
        // This is not efficient for very large age_group tables, but suitable for simple MVC
        $allAgeGroups = $this->ageGroupModel->getAllAgeGroups(); // Need to add this method to AgeGroupModel

        $ageGroupMap = [];
        foreach ($allAgeGroups as $ag) {
            if (!isset($ageGroupMap[$ag['category_id']])) {
                $ageGroupMap[$ag['category_id']] = [];
            }
            // Group by gender (M/F) and then by label/range
            $genderKey = strtoupper(substr($ag['gender'], 0, 1)); // 'M' or 'F'
            if (!isset($ageGroupMap[$ag['category_id']][$genderKey])) {
                $ageGroupMap[$ag['category_id']][$genderKey] = [];
            }
            $ageGroupMap[$ag['category_id']][$genderKey][] = $ag;
        }
        
        // Check for pre-selected category from GET parameter
        $preselectedCategoryId = filter_var($_GET['category_id'] ?? '', FILTER_VALIDATE_INT);
        if ($preselectedCategoryId) {
            // Validate if the preselected category actually exists
            $foundCategory = false;
            foreach ($categories as $cat) {
                if ($cat['category_id'] == $preselectedCategoryId) {
                    $foundCategory = true;
                    break;
                }
            }
            if (!$foundCategory) {
                $preselectedCategoryId = null; // Reset if invalid
            }
        }

        $data = [
            'categories' => $categories,
            'shippingOptions' => $shippingOptions,
            'runner' => $runner,
            'runnerAge' => $runnerAge, // Pass runner's age
            'runnerGender' => $runnerGender, // Pass runner's gender
            'error' => $_SESSION['error'] ?? null,
            'priceMapJson' => json_encode($priceMap),
            'shippingPriceMapJson' => json_encode($shippingPriceMap),
            'ageGroupMapJson' => json_encode($ageGroupMap), // Pass all age groups
            'currentYear' => date('Y'),
            'preselectedCategoryId' => $preselectedCategoryId,
        ];
        unset($_SESSION['error']);
        
        $this->render('runner/register', $data, 'main');
    }

    public function register() {
        Auth::requireLogin();
        Auth::requireRole('RUNNER');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /marathon/public/runner/register');
            exit;
        }

        $userId = $_SESSION['user_id'];
        $runner = $this->runnerModel->getRunnerByUserId($userId);

        if (!$runner) {
            $_SESSION['error'] = 'Runner profile not found. Cannot register. Please contact support.';
            header('Location: /marathon/public/runner/dashboard');
            exit;
        }

        $runnerId = $runner['runner_id'];
        $categoryId = filter_var($_POST['race_category'] ?? '', FILTER_VALIDATE_INT);
        $ageGroupId = filter_var($_POST['age_group'] ?? '', FILTER_VALIDATE_INT); // New: age_group_id
        $runnerType = $_POST['runner_type'] ?? '';
        $shippingId = filter_var($_POST['shipping_option'] ?? '', FILTER_VALIDATE_INT);
        $shirtSize = $_POST['shirt_size'] ?? '';

        // Basic validation
        if (!$categoryId || !$ageGroupId || empty($runnerType) || !$shippingId || empty($shirtSize)) {
            $_SESSION['error'] = 'Please fill in all required fields, including Age Group.'; // Updated error message
            header('Location: /marathon/public/runner/register');
            exit;
        }

        // Determine runner type based on age if not explicitly set by dropdown (e.g., if disabled)
        // For simplicity, we assume runner_type is directly from the form dropdown for now.
        // In a real app, this would involve calculating age from DOB.
        // Check for 'DISABLED' status from runner profile
        if ($runner['is_disabled']) {
            $runnerType = 'DISABLED'; // Override if runner is disabled
        } elseif ($runnerType === 'SENIOR_70_PLUS' && (date('Y') - date('Y', strtotime($runner['date_of_birth']))) < 70) {
            // If user selected SENIOR_70_PLUS but is not 70+, force to STANDARD
            $runnerType = 'STANDARD';
        } elseif ($runnerType === 'DISABLED' && !$runner['is_disabled']) {
            // If user selected DISABLED but is not actually disabled, force to STANDARD
             $runnerType = 'STANDARD';
        }


        // Get Price Rate
        $price = $this->priceRateModel->getPriceRate($categoryId, $runnerType);
        if ($price === false) {
            $_SESSION['error'] = 'Could not find price rate for selected category and runner type.';
            header('Location: /marathon/public/runner/register');
            exit;
        }

        // Get Shipping Price
        $shippingOption = $this->shippingOptionModel->getShippingOptionById($shippingId);
        if (!$shippingOption) {
            $_SESSION['error'] = 'Invalid shipping option selected.';
            header('Location: /marathon/public/runner/register');
            exit;
        }
        $shippingPrice = $shippingOption['price'];

        $totalAmount = $price + $shippingPrice;

        $data = [
            'runner_id' => $runnerId,
            'category_id' => $categoryId,
            'age_group_id' => $ageGroupId, // New: Store age_group_id
            'runner_type' => $runnerType,
            'shirt_size' => $shirtSize,
            'price' => $price,
            'shipping_id' => $shippingId,
            'total_amount' => $totalAmount,
            'payment_status' => 'PENDING' // Initial status
        ];

        if ($this->registrationModel->createRegistration($data)) {
            $_SESSION['success'] = 'Registration successful! Payment is pending.';
            header('Location: /marathon/public/runner/dashboard');
            exit;
        } else {
            $_SESSION['error'] = 'Failed to create registration. Please try again.';
            header('Location: /marathon/public/runner/register');
            exit;
        }
    }

    public function history() {
        Auth::requireLogin();
        Auth::requireRole('RUNNER');

        $userId = $_SESSION['user_id'];
        $runner = $this->runnerModel->getRunnerByUserId($userId);

        if (!$runner) {
            $_SESSION['error'] = 'Runner profile not found. Please contact support.';
            header('Location: /marathon/public/logout');
            exit;
        }

        $registrations = $this->registrationModel->getRegistrationsByRunnerId($runner['runner_id']);

        $data = [
            'runner' => $runner,
            'registrations' => $registrations,
            'success' => $_SESSION['success'] ?? null,
            'error' => $_SESSION['error'] ?? null,
        ];
        unset($_SESSION['success'], $_SESSION['error']);

        $this->render('runner/history', $data, 'main');
    }
}

