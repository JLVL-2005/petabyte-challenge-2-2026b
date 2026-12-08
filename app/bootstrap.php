<?php
/**
 * Arranque comun de Petabyte.
 * Cargo la configuracion, inicio la sesion con cookies protegidas y dejo
 * disponibles las funciones de apoyo, el idioma, la base de datos, la
 * autenticacion y la proteccion de formularios.
 */

if (!defined('APP_ROOT')) {
    define('APP_ROOT', dirname(__DIR__));
}
if (!defined('PUBLIC_ROOT')) {
    define('PUBLIC_ROOT', APP_ROOT . DIRECTORY_SEPARATOR . 'public');
}

$config = require APP_ROOT . '/config/config.php';
$GLOBALS['config'] = $config;

require APP_ROOT . '/app/helpers.php';
require APP_ROOT . '/app/i18n.php';

date_default_timezone_set(config('app.zona_horaria', 'America/Mexico_City'));

if (!is_dir(APP_ROOT . '/logs')) {
    @mkdir(APP_ROOT . '/logs', 0775, true);
}

if (config('app.debug')) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    ini_set('error_log', APP_ROOT . '/logs/error.log');
}

if (!defined('URL_BASE')) {
    $base = rtrim((string) config('app.url_base', ''), '/');
    define('URL_BASE', $base);
}

$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => cookiePath(),
        'domain' => '',
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_name('petabyte_sesion');
    session_start();
}

if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: same-origin');
    header('X-XSS-Protection: 1; mode=block');
}

require APP_ROOT . '/app/db.php';
require APP_ROOT . '/app/auth.php';
require APP_ROOT . '/app/csrf.php';
require APP_ROOT . '/app/validar.php';

cargarIdioma();
