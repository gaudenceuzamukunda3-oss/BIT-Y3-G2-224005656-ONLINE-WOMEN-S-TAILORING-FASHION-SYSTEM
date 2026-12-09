<?php

function start_app_session()
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    session_set_cookie_params(array(
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
    ));
    session_start();
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect_to($url)
{
    header('Location: ' . $url);
    exit;
}

function set_flash($type, $message)
{
    $_SESSION['flash'] = array('type' => $type, 'message' => $message);
}

function take_flash()
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $message = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $message;
}

function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf()
{
    $known = isset($_SESSION['csrf_token']) ? $_SESSION['csrf_token'] : '';
    $submitted = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';

    if (!is_string($submitted) || $known === '' || !hash_equals($known, $submitted)) {
        http_response_code(403);
        exit('The request could not be verified. Return to the form and try again.');
    }
}

function require_post()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit('This action requires a POST request.');
    }
}

function render_page($view, $data = array())
{
    extract($data, EXTR_SKIP);
    $viewFile = __DIR__ . '/../../public/Views/' . $view . '.php';
    require __DIR__ . '/../../public/Views/layout.php';
}

function current_user()
{
    return isset($GLOBALS['currentUser']) ? $GLOBALS['currentUser'] : null;
}

function require_login()
{
    if (current_user() === null) {
        set_flash('error', 'Please sign in to continue.');
        redirect_to('index.php?route=login');
    }
}

function require_admin()
{
    require_login();
    if (current_user()['role'] !== 'admin') {
        http_response_code(403);
        exit('You do not have permission to manage team accounts.');
    }
}
