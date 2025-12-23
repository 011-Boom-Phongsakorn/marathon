<?php

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Require database configuration and class
require_once __DIR__ . '/../app/config/db.php';

// Basic Autoloader for controllers and core files
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/../app/core/',
        __DIR__ . '/../app/controllers/',
        __DIR__ . '/../app/models/',
        __DIR__ . '/../app/middlewares/',
        // No need to include app/config here as db.php is explicitly required
    ];
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});


// --- Define Routes ---
// Static pages
Router::get('/', [HomeController::class, 'index']);
Router::get('races/{id}', [HomeController::class, 'showRaceDetails']); // New: Race detail page

// Auth
Router::get('login', [AuthController::class, 'showLoginForm']);
Router::post('login', [AuthController::class, 'login']);
Router::get('logout', [AuthController::class, 'logout']);
Router::get('register', [AuthController::class, 'showRegisterForm']); // New: Show registration form
Router::post('register', [AuthController::class, 'register']); // New: Handle registration submission

// Runner Routes - Protected by Runner Role
Router::get('runner/dashboard', [RunnerController::class, 'dashboard'], [Auth::class, 'requireRole', 'RUNNER']);
Router::get('runner/register', [RunnerController::class, 'showRegistrationForm'], [Auth::class, 'requireRole', 'RUNNER']);
Router::post('runner/register', [RunnerController::class, 'register'], [Auth::class, 'requireRole', 'RUNNER']);

// Admin Routes - Protected by Admin Role
Router::get('admin/dashboard', [AdminController::class, 'dashboard'], [Auth::class, 'requireRole', 'ADMIN']);

// Registrations
Router::get('admin/registrations', [AdminController::class, 'listRegistrations'], [Auth::class, 'requireRole', 'ADMIN']);
Router::post('admin/registrations/update', [AdminController::class, 'updateRegistration'], [Auth::class, 'requireRole', 'ADMIN']);

// Runners
Router::get('admin/runners', [AdminController::class, 'listRunners'], [Auth::class, 'requireRole', 'ADMIN']);
Router::get('admin/runners/{id}', [AdminController::class, 'viewRunner'], [Auth::class, 'requireRole', 'ADMIN']);

// Race Categories
Router::get('admin/race-categories', [AdminController::class, 'listRaceCategories'], [Auth::class, 'requireRole', 'ADMIN']);
Router::get('admin/race-categories/add', [AdminController::class, 'addRaceCategory'], [Auth::class, 'requireRole', 'ADMIN']); // For showing add form
Router::post('admin/race-categories/add', [AdminController::class, 'addRaceCategory'], [Auth::class, 'requireRole', 'ADMIN']); // For processing add form
Router::get('admin/race-categories/edit/{id}', [AdminController::class, 'editRaceCategory'], [Auth::class, 'requireRole', 'ADMIN']); // For showing edit form
Router::post('admin/race-categories/edit/{id}', [AdminController::class, 'editRaceCategory'], [Auth::class, 'requireRole', 'ADMIN']); // For processing edit form
Router::post('admin/race-categories/delete/{id}', [AdminController::class, 'deleteRaceCategory'], [Auth::class, 'requireRole', 'ADMIN']); // For processing delete

// Price Rates
Router::get('admin/price-rates', [AdminController::class, 'listPriceRates'], [Auth::class, 'requireRole', 'ADMIN']);
Router::get('admin/price-rates/add', [AdminController::class, 'addPriceRate'], [Auth::class, 'requireRole', 'ADMIN']); // For showing add form
Router::post('admin/price-rates/add', [AdminController::class, 'addPriceRate'], [Auth::class, 'requireRole', 'ADMIN']); // For processing add form
Router::get('admin/price-rates/edit/{id}', [AdminController::class, 'editPriceRate'], [Auth::class, 'requireRole', 'ADMIN']); // For showing edit form
Router::post('admin/price-rates/edit/{id}', [AdminController::class, 'editPriceRate'], [Auth::class, 'requireRole', 'ADMIN']); // For processing edit form
Router::post('admin/price-rates/delete/{id}', [AdminController::class, 'deletePriceRate'], [Auth::class, 'requireRole', 'ADMIN']); // For processing delete

// Shipping Options
Router::get('admin/shipping-options', [AdminController::class, 'listShippingOptions'], [Auth::class, 'requireRole', 'ADMIN']);
Router::get('admin/shipping-options/add', [AdminController::class, 'addShippingOption'], [Auth::class, 'requireRole', 'ADMIN']); // For showing add form
Router::post('admin/shipping-options/add', [AdminController::class, 'addShippingOption'], [Auth::class, 'requireRole', 'ADMIN']); // For processing add form
Router::get('admin/shipping-options/edit/{id}', [AdminController::class, 'editShippingOption'], [Auth::class, 'requireRole', 'ADMIN']); // For showing edit form
Router::post('admin/shipping-options/edit/{id}', [AdminController::class, 'editShippingOption'], [Auth::class, 'requireRole', 'ADMIN']); // For processing edit form
Router::post('admin/shipping-options/delete/{id}', [AdminController::class, 'deleteShippingOption'], [Auth::class, 'requireRole', 'ADMIN']); // For processing delete



// --- Dispatch the Router ---
$request_uri = $_SERVER['REQUEST_URI'];
$request_method = $_SERVER['REQUEST_METHOD'];
Router::dispatch($request_uri, $request_method);
