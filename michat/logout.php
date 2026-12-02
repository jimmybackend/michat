<?php
declare(strict_types=1);

// Cerrar únicamente la sesión PHP del navegador actual.
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

if (session_status() === PHP_SESSION_NONE && !session_start()) {
    http_response_code(500);
    exit('No se pudo cerrar la sesión. Intenta nuevamente.');
}

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    $options = [
        'expires' => time() - 3600,
        'path' => $params['path'],
        'domain' => $params['domain'],
        'secure' => $params['secure'],
        'httponly' => $params['httponly'],
    ];
    if (!empty($params['samesite'])) {
        $options['samesite'] = $params['samesite'];
    }
    setcookie(session_name(), '', $options);
}

if (session_status() === PHP_SESSION_ACTIVE && !session_destroy()) {
    http_response_code(500);
    exit('No se pudo cerrar la sesión. Intenta nuevamente.');
}

header('Location: /index.php', true, 303);
exit;
