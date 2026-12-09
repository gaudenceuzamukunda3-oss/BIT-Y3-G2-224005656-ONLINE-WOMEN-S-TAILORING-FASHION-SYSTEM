<?php

class AuthController
{
    private $records;

    public function __construct($records)
    {
        $this->records = $records;
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $identity = isset($_POST['identity']) && is_string($_POST['identity']) ? trim($_POST['identity']) : '';
            $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
            $errors = array();

            if ($identity === '') {
                $errors['identity'] = 'Enter your username or email address.';
            }
            if ($password === '') {
                $errors['password'] = 'Enter your password.';
            }

            if (!$errors) {
                $user = $this->records->authenticate($identity, $password);
                if ($user) {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $user['user_id'];
                    unset($_SESSION['csrf_token']);
                    csrf_token();
                    set_flash('success', 'Welcome back, ' . $user['username'] . '.');
                    redirect_to('index.php?route=dashboard');
                }
                $errors['login'] = 'The username/email or password is not correct.';
            }

            http_response_code(422);
            render_page('auth/login', array(
                'pageTitle' => 'Sign in',
                'errors' => $errors,
                'identity' => $identity,
            ));
            return;
        }

        render_page('auth/login', array(
            'pageTitle' => 'Sign in',
            'errors' => array(),
            'identity' => '',
        ));
    }

    public function logout()
    {
        require_post();
        verify_csrf();
        $_SESSION = array();
        if (ini_get('session.use_cookies')) {
            $parameters = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $parameters['path'], $parameters['domain'], $parameters['secure'], $parameters['httponly']);
        }
        session_destroy();
        redirect_to('index.php?route=login');
    }
}
