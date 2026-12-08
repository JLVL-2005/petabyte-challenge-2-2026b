<?php
/**
 * Eliminacion de un producto.
 * Solo el rol administrador puede borrar. La operacion llega por POST, con
 * token CSRF y confirmacion desde la ventana modal.
 */

require __DIR__ . '/../../app/bootstrap.php';
require APP_ROOT . '/app/productos.php';
requerirAdministrador();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    flashError(t('error.post'));
    redirigir(url('productos/'));
}

verificarCsrf();

$id = (int) post('id', 0);
$producto = $id > 0 ? productoPorId($id) : null;

if (!$producto) {
    flashError(t('productos.no_encontrado'));
    redirigir(url('productos/'));
}

try {
    consulta('DELETE FROM productos WHERE id = :id', ['id' => $id]);
    flashExito(t('productos.eliminado'));
} catch (PDOException $error) {
    error_log('Error al eliminar producto: ' . $error->getMessage());
    flashError(t('productos.error_eliminar'));
}

redirigir(url('productos/'));
