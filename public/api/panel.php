<?php
/**
 * Respuesta JSON del panel.
 * La uso para actualizar indicadores, graficas y registros recientes sin
 * recargar la pagina cuando se cambia el filtro.
 */

require __DIR__ . '/../../app/bootstrap.php';
require APP_ROOT . '/app/panel_datos.php';

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');

requerirSesion(true);

$categoriaId = (int) pedir('categoria', 0);
$proveedorId = (int) pedir('proveedor', 0);

if ($categoriaId < 0) {
    $categoriaId = 0;
}
if ($proveedorId < 0) {
    $proveedorId = 0;
}

$datos = datosPanel($categoriaId, $proveedorId);
$datos['ok'] = true;
$datos['mensaje'] = t('panel.actualizado');

echo json_encode($datos, JSON_UNESCAPED_UNICODE);
