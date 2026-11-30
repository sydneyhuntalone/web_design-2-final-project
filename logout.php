<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';


// Remove all session variables.
$_SESSION = [];


// Expire the session cookie.
if (ini_get('session.use_cookies')) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'] ?? 'Lax',
        ]
    );
}


// Destroy the session.
session_destroy();


// Redirect to the home page.
header('Location: landing-page.php?logged_out=1');

exit;