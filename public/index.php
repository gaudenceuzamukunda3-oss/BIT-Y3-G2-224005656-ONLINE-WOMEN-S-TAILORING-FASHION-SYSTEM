<?php

ini_set('display_errors', '0');
error_reporting(E_ALL);
set_exception_handler(function ($exception) {
    error_log('Tailoring system request failed: ' . $exception->getMessage());
    http_response_code(500);
    if (isset($_GET['route']) && $_GET['route'] === 'api-search') {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(array('message' => 'The request could not be completed. Please try again.'));
    } else {
        echo 'The application could not complete this request. Please try again.';
    }
});

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/Support/Database.php';
require_once __DIR__ . '/../src/Support/entities.php';
require_once __DIR__ . '/../src/Support/helpers.php';
require_once __DIR__ . '/../src/Models/RecordModel.php';
require_once __DIR__ . '/../src/Controllers/AuthController.php';
require_once __DIR__ . '/../src/Controllers/RecordController.php';
require_once __DIR__ . '/../src/Controllers/ApiController.php';

start_app_session();
$route = isset($_GET['route']) && is_string($_GET['route']) ? $_GET['route'] : 'dashboard';
$currentUser = null;

if ($route === 'api-search' && !isset($_SESSION['user_id'])) {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(401);
    echo json_encode(array('message' => 'Sign in to search studio records.'));
    exit;
}

if ($route === 'login' && $_SERVER['REQUEST_METHOD'] === 'GET' && !isset($_SESSION['user_id'])) {
    $GLOBALS['currentUser'] = null;
    render_page('auth/login', array(
        'pageTitle' => 'Sign in',
        'errors' => array(),
        'identity' => '',
    ));
    exit;
}

if ($route !== 'login' && $route !== 'api-search' && !isset($_SESSION['user_id'])) {
    set_flash('error', 'Please sign in to continue.');
    redirect_to('index.php?route=login');
}

$records = new RecordModel();

if (isset($_SESSION['user_id'])) {
    $currentUser = $records->findActiveUser((int) $_SESSION['user_id']);
    if ($currentUser === null) {
        $_SESSION = array();
        session_regenerate_id(true);
    }
}
$GLOBALS['currentUser'] = $currentUser;

$auth = new AuthController($records);

if ($route === 'login') {
    if (current_user() !== null) {
        redirect_to('index.php?route=dashboard');
    }
    $auth->login();
    exit;
}

if ($route === 'logout') {
    require_login();
    $auth->logout();
    exit;
}

if ($route === 'api-search') {
    header('Content-Type: application/json; charset=utf-8');
    if (current_user() === null) {
        http_response_code(401);
        echo json_encode(array('message' => 'Sign in to search studio records.'));
        exit;
    }
    $entity = isset($_GET['entity']) && is_string($_GET['entity']) ? $_GET['entity'] : '';
    if ($entity === 'users' && current_user()['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('message' => 'You do not have permission to search team accounts.'));
        exit;
    }
    (new ApiController($records))->search();
    exit;
}

require_login();

if ($route === 'dashboard') {
    render_page('dashboard', array(
        'pageTitle' => 'Order overview',
        'counts' => $records->dashboardCounts(),
        'recentOrders' => array_slice($records->listRecords('orders'), 0, 5),
    ));
    exit;
}

$definition = entity_definition($route);
if ($definition === null) {
    http_response_code(404);
    render_page('not-found', array('pageTitle' => 'Page not found'));
    exit;
}
if (!empty($definition['admin_only'])) {
    require_admin();
}

$action = isset($_GET['action']) && is_string($_GET['action']) ? $_GET['action'] : 'index';
$controller = new RecordController($records, $route);
if ($action === 'index') {
    $controller->index();
} elseif ($action === 'new' || $action === 'edit') {
    $controller->form();
} elseif ($action === 'save') {
    $controller->save();
} elseif ($action === 'delete') {
    $controller->delete();
} else {
    http_response_code(404);
    render_page('not-found', array('pageTitle' => 'Page not found'));
}
