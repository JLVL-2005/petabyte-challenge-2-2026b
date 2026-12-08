<?php
/**
 * Guarda la apariencia y el idioma elegidos por la persona.
 * La preferencia se conserva en una cookie y en la sesion para que se
 * mantenga entre visitas.
 */

require __DIR__ . '/../app/bootstrap.php';
verificarCsrf();

$accion = post('accion');
$volver = post('volver', 'index.php');
$duracion = time() + (365 * 24 * 60 * 60);

if ($accion === 'tema') {
    $tema = post('tema');
    if (opcionValida($tema, ['arena', 'marfil', 'negro'])) {
        $_SESSION['tema'] = $tema;
        setcookie('petabyte_tema', $tema, [
            'expires' => $duracion,
            'path' => cookiePath(),
            'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        flashExito(t('comun.operacion_exitosa'));
    }
}

if ($accion === 'idioma') {
    $idioma = post('idioma');
    if (opcionValida($idioma, ['es', 'en'])) {
        $_SESSION['idioma'] = $idioma;
        setcookie('petabyte_idioma', $idioma, [
            'expires' => $duracion,
            'path' => cookiePath(),
            'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
}

redirigir(volverSeguro($volver, 'index.php'));
