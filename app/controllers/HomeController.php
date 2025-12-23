<?php

class HomeController extends Controller {
    private $raceCategoryModel;
    private $priceRateModel;
    private $registrationModel;

    public function __construct() {
        $this->raceCategoryModel = new RaceCategoryModel();
        $this->priceRateModel = new PriceRateModel();
        $this->registrationModel = new RegistrationModel();
    }

    public function index() {
        $data = [];
        if (isset($_SESSION['user_id'])) {
            // User is logged in, show race info
            $categories = $this->raceCategoryModel->getAllCategories();
            $allPriceRates = $this->priceRateModel->getAllPriceRates();
            $participantCounts = $this->registrationModel->getParticipantCountsByCategory();

            // Prepare price map for easy lookup
            $priceMap = [];
            foreach ($allPriceRates as $rate) {
                // Assuming STANDARD is the default displayed price for non-specific scenarios
                if (!isset($priceMap[$rate['category_id']])) {
                    $priceMap[$rate['category_id']] = [];
                }
                $priceMap[$rate['category_id']][$rate['runner_type']] = $rate['price'];
            }

            // Prepare participant count map
            $participantCountMap = [];
            foreach ($participantCounts as $count) {
                $participantCountMap[$count['category_id']] = $count['participant_count'];
            }

            $data = [
                'logged_in' => true,
                'categories' => $categories,
                'priceMap' => $priceMap,
                'participantCountMap' => $participantCountMap,
            ];
        } else {
            // User is not logged in, show static welcome content
            $data = [
                'logged_in' => false,
                'page_title' => 'Welcome to Chombueng Marathon!',
                'description' => 'Register for exciting races and manage your participation.'
            ];
        }
        $this->render('home/index', $data, 'main');
    }

    public function showRaceDetails($id) {

        $categoryId = filter_var($id, FILTER_VALIDATE_INT);
        if (!$categoryId) {
            $_SESSION['error'] = 'Invalid race category ID.';
            header('Location: /marathon/public/');
            exit;
        }

        $category = $this->raceCategoryModel->getCategoryById($categoryId);
        if (!$category) {
            $_SESSION['error'] = 'Race category not found.';
            header('Location: /marathon/public/');
            exit;
        }

        $priceRates = $this->priceRateModel->getPriceRatesByCategoryId($categoryId);
        $participantCounts = $this->registrationModel->getParticipantCountsByCategory();
        $participantCount = $participantCounts[$categoryId]['participant_count'] ?? 0;

        $data = [
            'category' => $category,
            'priceRates' => $priceRates,
            'participantCount' => $participantCount,
            'error' => $_SESSION['error'] ?? null,
        ];
        unset($_SESSION['error']);
        
        $this->render('home/race_details', $data, 'main');
    }    public function showParticipants($categoryId) {
        $categoryId = filter_var($categoryId, FILTER_VALIDATE_INT);
        if (!$categoryId) {
            $_SESSION['error'] = 'Invalid race category ID.';
            header('Location: /marathon/public/');
            exit;
        }

        $category = $this->raceCategoryModel->getCategoryById($categoryId);
        if (!$category) {
            $_SESSION['error'] = 'Race category not found.';
            header('Location: /marathon/public/');
            exit;
        }

        $searchTerm = filter_input(INPUT_GET, 'search', FILTER_SANITIZE_STRING);

        // Fetch paid participants for this category
        $participants = $this->registrationModel->getPaidParticipantsByCategoryId($categoryId, $searchTerm);

        $data = [
            'category' => $category,
            'participants' => $participants,
            'searchTerm' => $searchTerm, // Pass search term to view
            'error' => $_SESSION['error'] ?? null,
        ];
        unset($_SESSION['error']);
        
        $this->render('home/participants', $data, 'main');
    }
}
