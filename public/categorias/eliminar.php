<?php
/**
 * Eliminacion de categorias.
 * Antes de borrar reviso que no tenga productos asociados para respetar la
 * integridad referencial. Solo el administrador puede ejecutar esta accion.
 */

require __DIR__ . '/../../app/bootstrap.php';
require APP_ROOT . '/app/categorias.php';
requerirAdministrador();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    flashError(t('error.post'));
    redirigir(url('categorias/'));
}

verificarCsrf();

$id = (int) post('id', 0);
$categoria = $id > 0 ? categoriaPorId($id) : null;

if (!$categoria) {
    flashError(t('categorias.no_encontrada'));
    redirigir(url('categorias/'));
}

if (productosDeCategoria($id) > 0) {
    flashError(t('categorias.eliminar_bloqueado'));
    redirigir(url('categorias/'));
}

try {
    consulta('DELETE FROM categorias WHERE id = :id', ['id' => $id]);
    flashExito(t('categorias.eliminada'));
} catch (PDOException $error) {
    error_log('Error al eliminar categoria: ' . $error->getMessage());
    flashError(t('categorias.error_eliminar'));
}

redirigir(url('categorias/'));
