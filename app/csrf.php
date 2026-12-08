<?php
/**
 * Proteccion contra falsificacion de peticiones en sitios cruzados.
 * Cada formulario lleva un token ligado a la sesion y toda operacion que
 * modifica datos lo comprueba antes de tocar la base de datos.
 */

function guardarTokenCsrf()
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfToken()
{
    return guardarTokenCsrf();
}

function csrfCampo()
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

function csrfValido($token)
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function verificarCsrf($json = false)
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        if ($json) {
            http_response_code(405);
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode(['ok' => false, 'mensaje' => t('error.metodo')]);
            exit;
        }
        flashError(t('error.post'));
        redirigir(url('index.php'));
    }

    $token = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    if (csrfValido($token)) {
        return;
    }

    if ($json) {
        http_response_code(419);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['ok' => false, 'mensaje' => t('error.csrf')]);
        exit;
    }

    flashError(t('error.csrf'));
    $destino = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : url('index.php');
    redirigir(volverSeguro($destino));
}
