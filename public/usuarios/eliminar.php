<?php
/**
 * Eliminacion de usuarios.
 * Compruebo en el servidor que quien borra sea administrador, que no sea su
 * propia cuenta y que quede al menos un administrador activo.
 */

require __DIR__ . '/../../app/bootstrap.php';
require APP_ROOT . '/app/usuarios.php';
requerirAdministrador();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    flashError(t('error.post'));
    redirigir(url('usuarios/'));
}

verificarCsrf();

$id = (int) post('id', 0);
$propio = usuarioActual();
$usuarioFila = $id > 0 ? usuarioPorId($id) : null;

if (!$usuarioFila) {
    flashError(t('usuarios.no_encontrado'));
    redirigir(url('usuarios/'));
}

if ((int) $usuarioFila['id'] === (int) $propio['id']) {
    flashError(t('usuarios.eliminar_propio'));
    redirigir(url('usuarios/'));
}

if ($usuarioFila['rol'] === 'administrador' && (int) $usuarioFila['activo'] === 1 && contarAdministradores($id) === 0) {
    flashError(t('usuarios.eliminar_ultimo_admin'));
    redirigir(url('usuarios/'));
}

try {
    consulta('DELETE FROM usuarios WHERE id = :id', ['id' => $id]);
    flashExito(t('usuarios.eliminado'));
} catch (PDOException $error) {
    error_log('Error al eliminar usuario: ' . $error->getMessage());
    flashError(t('usuarios.error_eliminar'));
}

redirigir(url('usuarios/'));
