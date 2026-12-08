<?php
/**
 * Cierre de sesion.
 * Solo acepto la peticion por POST y con el token del formulario para evitar
 * que un enlace externo cierre la sesion de la persona.
 */

require __DIR__ . '/../app/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    flashError(t('error.metodo'));
    redirigir(url('index.php'));
}

verificarCsrf();
cerrarSesion();

session_start();
flashExito(t('login.cerrada'));
redirigir(url('login.php'));
