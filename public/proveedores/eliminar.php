<?php
/**
 * Eliminacion de proveedores.
 * Solo el administrador puede borrar y nunca permito eliminar un proveedor
 * con productos asociados.
 */

require __DIR__ . '/../../app/bootstrap.php';
require APP_ROOT . '/app/proveedores.php';
requerirAdministrador();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    flashError(t('error.post'));
    redirigir(url('proveedores/'));
}

verificarCsrf();

$id = (int) post('id', 0);
$proveedor = $id > 0 ? proveedorPorId($id) : null;

if (!$proveedor) {
    flashError(t('proveedores.no_encontrado'));
    redirigir(url('proveedores/'));
}

if (productosDeProveedor($id) > 0) {
    flashError(t('proveedores.eliminar_bloqueado'));
    redirigir(url('proveedores/'));
}

try {
    consulta('DELETE FROM proveedores WHERE id = :id', ['id' => $id]);
    flashExito(t('proveedores.eliminado'));
} catch (PDOException $error) {
    error_log('Error al eliminar proveedor: ' . $error->getMessage());
    flashError(t('proveedores.error_eliminar'));
}

redirigir(url('proveedores/'));
